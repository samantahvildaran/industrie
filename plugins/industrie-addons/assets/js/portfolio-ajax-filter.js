
(function ($) {
	'use strict';

	function PortfolioAjax($wrapper) {
		this.$wrapper = $wrapper;
		this.$grid    = $wrapper.find('.row.rs-ajax-grid').first();
		this.$pager   = $wrapper.find('.rs-portfolio-ajax-pagination').first();
		this.$loader  = $wrapper.find('.rs-portfolio-ajax-loader').first();
		this.category = '';
		this.page     = 1;
	}

	PortfolioAjax.prototype.load = function (category, page) {
		var self = this;

		this.$wrapper.addClass('rs-ajax-loading');

		$.post(rsPortfolioAjax.url, {
			action: rsPortfolioAjax.action,
			nonce: this.$wrapper.data('rs-nonce'),
			post_id: this.$wrapper.data('rs-post'),
			widget_id: this.$wrapper.data('rs-widget'),
			category: category,
			paged: page
		}).done(function (html) {
			self.category = category;
			self.page     = page;

			var $res   = $('<div/>').html(html);
			var $links = $res.children('.nav-links').detach();
			self.$loader.detach();
			self.$grid.empty().append($res.children()).append(self.$loader);
			self.$pager.empty().append($links);

		}).fail(function (xhr) {
			window.console && console.error('[rs-portfolio] ajax error', xhr.status, xhr.responseText || xhr.statusText);

		}).always(function () {
			self.$wrapper.removeClass('rs-ajax-loading');
		});
	};

	PortfolioAjax.prototype.init = function () {
		var self = this;

		if (!this.$grid.length) {
			return;
		}

		this.$wrapper.find('.portfolio-filter button')
			.off('click.rsPortfolioAjax')
			.on('click.rsPortfolioAjax', function (event) {
				event.preventDefault();
				event.stopPropagation();

				var $button = $(this);

				$button.siblings().removeClass('active');
				$button.addClass('active');

				self.load($button.attr('data-category') || '', 1);
			});

		this.$pager
			.off('click.rsPortfolioAjax')
			.on('click.rsPortfolioAjax', 'a.page-numbers', function (event) {
				event.preventDefault();
				event.stopPropagation();

				self.load(self.category, parseInt($(this).data('page'), 10) || 1);
			});
	};

	function initAll(context) {
		$(context).find('.rs-portfolio-ajax').addBack('.rs-portfolio-ajax').each(function () {
			var $wrapper = $(this);

			if ($wrapper.data('rsAjaxReady')) {
				return;
			}

			$wrapper.data('rsAjaxReady', true);
			new PortfolioAjax($wrapper).init();
		});
	}

	$(function () {
		initAll(document);
	});

	$(window).on('elementor/frontend/init', function () {
		if ('undefined' === typeof elementorFrontend) {
			return;
		}

		elementorFrontend.hooks.addAction(
			'frontend/element_ready/rsportfolio-filter.default',
			function ($scope) {
				initAll($scope);
			}
		);
	});

}(jQuery));
