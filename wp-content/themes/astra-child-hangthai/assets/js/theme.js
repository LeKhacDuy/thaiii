/**
 * Hàng Thái Chính Hãng - tương tác giao diện.
 * Không phụ thuộc thư viện ngoài.
 */
( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		setupCategoryDropdown();
		setupProductTabs();
		setupSortAutoSubmit();
	} );

	/** Nút "Danh mục sản phẩm" mở / đóng danh sách (dùng chính trên mobile). */
	function setupCategoryDropdown() {
		var toggle = document.getElementById( 'th-cat-toggle' );
		var panel = document.getElementById( 'th-cat-dropdown' );

		if ( ! toggle || ! panel ) {
			return;
		}

		toggle.addEventListener( 'click', function ( event ) {
			event.stopPropagation();
			var isOpen = ! panel.hidden;
			panel.hidden = isOpen;
			toggle.setAttribute( 'aria-expanded', String( ! isOpen ) );
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( panel.hidden ) {
				return;
			}
			if ( ! panel.contains( event.target ) && ! toggle.contains( event.target ) ) {
				panel.hidden = true;
				toggle.setAttribute( 'aria-expanded', 'false' );
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && ! panel.hidden ) {
				panel.hidden = true;
				toggle.setAttribute( 'aria-expanded', 'false' );
				toggle.focus();
			}
		} );
	}

	/** Tab ở trang chi tiết sản phẩm. */
	function setupProductTabs() {
		var blocks = document.querySelectorAll( '[data-th-tabs]' );

		Array.prototype.forEach.call( blocks, function ( block ) {
			var buttons = block.querySelectorAll( '[data-th-tab]' );
			var panels = block.querySelectorAll( '[data-th-panel]' );

			Array.prototype.forEach.call( buttons, function ( button ) {
				button.addEventListener( 'click', function () {
					var target = button.getAttribute( 'data-th-tab' );

					Array.prototype.forEach.call( buttons, function ( other ) {
						var active = other === button;
						other.classList.toggle( 'active', active );
						other.setAttribute( 'aria-selected', String( active ) );
					} );

					Array.prototype.forEach.call( panels, function ( panel ) {
						panel.hidden = panel.getAttribute( 'data-th-panel' ) !== target;
					} );
				} );
			} );
		} );
	}

	/** Đổi cách sắp xếp là tải lại danh sách ngay. */
	function setupSortAutoSubmit() {
		var select = document.getElementById( 'th-orderby' );

		if ( ! select || ! select.form ) {
			return;
		}

		select.addEventListener( 'change', function () {
			select.form.submit();
		} );
	}
} )();

/**
 * Bo chon bien the cho san pham co nhieu lua chon (mau, quy cach...).
 * Che do trung bay tat chuc nang mua hang nen khong dung duoc bo chon
 * mac dinh cua WooCommerce - day la ban tu viet, chi de xem gia.
 */
( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		var khoi = document.querySelector( '.th-variations' );
		if ( ! khoi ) {
			return;
		}

		var bienThe;
		try {
			bienThe = JSON.parse( khoi.dataset.bienthe );
		} catch ( e ) {
			return;
		}
		if ( ! bienThe || ! bienThe.length ) {
			return;
		}

		var oGia     = document.querySelector( '[data-o-gia]' );
		var giaHien  = document.querySelector( '[data-gia-hien]' );
		var giaGoc   = document.querySelector( '[data-gia-goc]' );
		var tietKiem = document.querySelector( '[data-tiet-kiem]' );
		var oChon    = khoi.querySelector( '.th-var-chon' );
		var chonGT   = khoi.querySelector( '.th-var-chon-gt' );
		var nhac     = khoi.querySelector( '.th-var-nhac' );
		var hangs    = [].slice.call( khoi.querySelectorAll( '.th-var-options' ) );
		var dangChon = {};

		// Nho lai trang thai gia luc moi vao, de khi khach bo chon thi tra ve nhu cu
		var giaBanDau = {
			hien:      giaHien.innerHTML,
			goc:       giaGoc.innerHTML,
			gocAn:     giaGoc.hidden,
			tietKiem:  tietKiem.innerHTML,
			tkAn:      tietKiem.hidden
		};

		hangs.forEach( function ( hang ) {
			hang.addEventListener( 'click', function ( ev ) {
				var nut = ev.target.closest( '.th-var-chip' );
				if ( ! nut || nut.disabled ) {
					return;
				}

				var thuocTinh = hang.dataset.thuoctinh;
				var giaTri    = nut.dataset.giaTri;

				// Bam la chon. Khong bo chon khi bam lai, vi khach lo bam trung
				// se thay gia nhay ve khoang gia ma khong hieu tai sao.
				if ( dangChon[ thuocTinh ] === giaTri ) {
					return;
				}
				hang.querySelectorAll( '.th-var-chip' ).forEach( function ( n ) {
					n.classList.remove( 'active' );
				} );
				nut.classList.add( 'active' );
				dangChon[ thuocTinh ] = giaTri;

				capNhat();
			} );
		} );

		/** Bien the nao khop voi nhung gi dang chon. */
		function timKhop( chon ) {
			return bienThe.filter( function ( bt ) {
				return Object.keys( chon ).every( function ( k ) {
					var v = bt.thuoctinh[ k ];
					// Gia tri rong nghia la bien the do nhan moi lua chon
					return ! v || v === chon[ k ];
				} );
			} );
		}

		function capNhat() {
			// Mo khoa / khoa cac lua chon khong con kha dung
			hangs.forEach( function ( hang ) {
				var tt = hang.dataset.thuoctinh;
				hang.querySelectorAll( '.th-var-chip' ).forEach( function ( nut ) {
					var thu = Object.assign( {}, dangChon );
					thu[ tt ] = nut.dataset.giaTri;
					var co = timKhop( thu ).some( function ( bt ) {
						return bt.con_hang;
					} );
					nut.disabled = ! co;
					nut.classList.toggle( 'het-hang', ! co );
				} );
			} );

			var duSo = hangs.length === Object.keys( dangChon ).length;
			var khop = timKhop( dangChon );

			if ( duSo && khop.length === 1 ) {
				hienGia( khop[ 0 ] );
			} else {
				datLai();
			}
		}

		function dinhDang( so ) {
			return new Intl.NumberFormat( 'vi-VN' ).format( Math.round( so ) ) + ' ₫';
		}

		function hienGia( bt ) {
			giaHien.textContent = dinhDang( bt.gia );

			var chenh = bt.gia_goc - bt.gia;
			if ( chenh > 0 ) {
				giaGoc.textContent   = dinhDang( bt.gia_goc );
				tietKiem.textContent = 'Tiết kiệm: ' + dinhDang( chenh );
				giaGoc.hidden        = false;
				tietKiem.hidden      = false;
			} else {
				giaGoc.hidden   = true;
				tietKiem.hidden = true;
			}

			chonGT.textContent = hangs.map( function ( h ) {
				var n = h.querySelector( '.th-var-chip.active' );
				return n ? n.textContent.trim() : '';
			} ).filter( Boolean ).join( ' · ' );

			oChon.hidden = false;
			nhac.hidden  = true;
			oGia.classList.add( 'da-chon' );

			// Doi anh chinh neu bien the co anh rieng
			if ( bt.anh ) {
				var img = document.querySelector( '.th-single-main-img' );
				if ( img ) {
					img.src = bt.anh;
					img.removeAttribute( 'srcset' );
				}
			}
		}

		function datLai() {
			giaHien.innerHTML  = giaBanDau.hien;
			giaGoc.innerHTML   = giaBanDau.goc;
			giaGoc.hidden      = giaBanDau.gocAn;
			tietKiem.innerHTML = giaBanDau.tietKiem;
			tietKiem.hidden    = giaBanDau.tkAn;

			oChon.hidden = true;
			nhac.hidden  = false;
			oGia.classList.remove( 'da-chon' );
		}

		capNhat();
	} );
} )();

/**
 * Thu vien anh san pham: bam anh nho de doi anh lon tai cho.
 */
( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		var thuVien = document.querySelector( '.th-single-gallery' );
		var anhLon  = document.querySelector( '.th-single-main-img' );
		if ( ! thuVien || ! anhLon ) {
			return;
		}

		thuVien.addEventListener( 'click', function ( ev ) {
			var nut = ev.target.closest( '.th-gallery-thumb' );
			if ( ! nut ) {
				return;
			}

			var nguon = nut.dataset.anhLon;
			if ( ! nguon ) {
				return;
			}

			anhLon.src = nguon;
			// Bo srcset va sizes, neu khong trinh duyet van chon anh cu
			anhLon.removeAttribute( 'srcset' );
			anhLon.removeAttribute( 'sizes' );

			thuVien.querySelectorAll( '.th-gallery-thumb' ).forEach( function ( n ) {
				n.classList.remove( 'active' );
			} );
			nut.classList.add( 'active' );
		} );
	} );
} )();
