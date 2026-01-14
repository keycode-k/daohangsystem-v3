; $(document).ready(function () {
	// 发起认证请求
	$.ajax({
		type: "get",
		url: 'server.php',
		data: {
			action: 'getAuth'
		},
		dataType: "json",
		success: function (response) {
			if (response.auth === true) {
				hideSponsorshipInfo();
				removeShade();
			} else {
				showSponsorshipPopup(response);
			}
		},
		error: function () {
			showSponsorshipPopup({
				title: '请求失败',
				message: '啊哦，认证服务器开小差了，请手动关闭此弹窗。'
			});
		}
	});

	// 关闭赞助说明
	function hideSponsorshipInfo() {
		$('#auth').hide();
	}

	// 前往赞助页面
	function goToSponsorship() {
		window.location.href = 'http://auth.yihang.info';
	}

	// 显示赞助弹窗
	function showSponsorshipPopup(data) {
		$.confirm({
			title: data.title || '赞助提示',
			content: data.message || '考虑支持一下易航吗？',
			animation: 'scale',
			closeAnimation: 'scale',
			buttons: {
				'狠心关闭': function () {
					removeShade();
				},
				'已施舍 刷新状态': {
					btnClass: 'btn-dark',
					action: function () {
						$.get('server.php', { name: 'auth', action: 'clear' },
							function (data) {
								window.location.reload();
							}
						);
					}
				},
				'前往施舍': {
					btnClass: 'btn-blue',
					action: function () {
						goToSponsorship();
					}
				}
			}
		});
	}

	// 移除遮罩层
	function removeShade() {
		$("body>.shade").remove();
		setTimeout(function () {
			$("#loading-animation").fadeOut(500);
		}, 500);
	}

	// 如果是演示模式，不执行后续操作
	if (window.SERVER.DEMO_MODE) {
		return;
	}

	// 获取新闻数据
	$.get('server.php', { action: 'getData' }, function (response) {
		if (document.getElementById('sponsor')) document.getElementById('sponsor').innerHTML = response.sponsor
		if (document.getElementById('notice')) document.getElementById('notice').innerHTML = response.notice

		var news = response.news;
		$('#server_msg').show();
		$('#server_msg span span').text(news.length);
		$('#server_msg div div div span span').text(news.length);
		for (let key in news) {
			let a = $('<a>', {
				target: news[key].target,
				href: news[key].href,
				text: news[key].text,
				class: 'dropdown-item'
			});
			$('#server_msg .dropdown-menu div .lyear-scroll').append(a);
		}
	}, "json");
});