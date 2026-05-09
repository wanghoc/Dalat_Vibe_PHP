<?php
/**
 * Internationalization — Translation arrays for DalatVibe
 *
 * @package DalatVibe
 */

function dalatvibe_get_all_translations() {
	return array(
		'en' => dalatvibe_get_translations( 'en' ),
		'vi' => dalatvibe_get_translations( 'vi' ),
		'ko' => dalatvibe_get_translations( 'ko' ),
		'fr' => dalatvibe_get_translations( 'fr' ),
		'zh' => dalatvibe_get_translations( 'zh' ),
	);
}

function dalatvibe_get_translations( $lang = 'en' ) {
	$all = array(
		'en' => array(
			'nav' => array( 'home'=>'Home','weather'=>'Weather','recs'=>'Curation','local'=>'Dining','intro'=>'Dalat','community'=>'Community' ),
			'auth' => array( 'login'=>'Login','logout'=>'Logout','profile'=>'My Profile','register'=>'Register','email'=>'Email','password'=>'Password','username'=>'Username','confirmPassword'=>'Confirm Password','noAccount'=>"Don't have an account?",'hasAccount'=>'Already have an account?','signUp'=>'Sign Up','signIn'=>'Sign In' ),
			'hero' => array( 'title'=>"Discover the\nMisty Highlands",'subtitle'=>'Dalat: The Marvelous Essence of a Blessed Land.' ),
			'sections' => array( 'aiPicks'=>'AI Picks','forecastCuration'=>"Forecast-Based Curation: Today's Perfect Match",'viewAllRecs'=>'View All Recommendations','localFavorites'=>'Local Favorites','localGemsTitle'=>'The Dalat Palate: Hidden Local Gems','discoverLocalEats'=>'Discover Local Eats','location'=>'Location','exploreCity'=>'Explore Dalat City','mapDescription'=>'Interactive Map of Key Locations & Attractions' ),
			'detail' => array( 'openNow'=>'Open Now','closed'=>'Closed','about'=>'About','aiTip'=>"AI's Tip",'location'=>'Location','hours'=>'Hours','getDirections'=>'Get Directions','reviews'=>'Reviews','writeReview'=>'Write a Review','call'=>'Call','share'=>'Share','save'=>'Save','saved'=>'Saved' ),
			'weather' => array( 'title'=>'Weather Forecast','today'=>'Today','feelsLike'=>'Feels like','humidity'=>'Humidity','wind'=>'Wind','forecast'=>'5-Day Forecast','dalatHighlands'=>'Dalat Highlands','currentConditions'=>'Current Conditions','dayForecast'=>'Day Forecast','hourlyBreakdown'=>'Hourly Breakdown','smartSuggestions'=>'Smart Suggestions','outdoorAdventures'=>'Outdoor Adventures','cozyIndoorRetreats'=>'Cozy Indoor Retreats','perfectDestinations'=>'Perfect destinations based on current conditions','tapToSeeHourly'=>'Tap any day to see the full hourly breakdown','outfitGuide'=>'Outfit Guide','outerwear'=>'Outerwear','top'=>'Top','bottom'=>'Bottom','warmer'=>'Warmer','standard'=>'Standard','cooler'=>'Cooler','loading'=>'Loading weather data...','unavailable'=>'Weather Unavailable' ),
			'chat' => array( 'title'=>'Dalat AI Guide','greeting'=>"Hello! I'm your Dalat travel assistant. What would you like to explore today? 🌸",'placeholder'=>'Ask about Dalat...','loginPlaceholder'=>'Login required to use AI chat...','thinking'=>'Thinking...','loginRequired'=>'Please login first to use the AI assistant.','errorProcess'=>'Sorry, I encountered an issue. Please try again!','errorConnection'=>'Unable to connect to server.' ),
			'common' => array( 'loading'=>'Loading...','error'=>'Error','retry'=>'Retry','cancel'=>'Cancel','confirm'=>'Confirm','close'=>'Close','seeMore'=>'See More','viewAll'=>'View All' ),
		),
		'vi' => array(
			'nav' => array( 'home'=>'Trang chủ','weather'=>'Thời tiết','recs'=>'Gợi ý AI','local'=>'Ẩm thực','intro'=>'Đà Lạt','community'=>'Cộng đồng' ),
			'auth' => array( 'login'=>'Đăng nhập','logout'=>'Đăng xuất','profile'=>'Hồ sơ của tôi','register'=>'Đăng ký','email'=>'Email','password'=>'Mật khẩu','username'=>'Tên người dùng','confirmPassword'=>'Xác nhận mật khẩu','noAccount'=>'Chưa có tài khoản?','hasAccount'=>'Đã có tài khoản?','signUp'=>'Đăng ký','signIn'=>'Đăng nhập' ),
			'hero' => array( 'title'=>"Khám phá\nCao nguyên Sương mù",'subtitle'=>'Đà Lạt - Kết tinh kỳ diệu từ đất lành.' ),
			'sections' => array( 'aiPicks'=>'AI Chọn lọc','forecastCuration'=>'Gợi ý theo Thời tiết: Điểm đến Hoàn hảo Hôm nay','viewAllRecs'=>'Xem tất cả Gợi ý','localFavorites'=>'Yêu thích Địa phương','localGemsTitle'=>'Ẩm thực Đà Lạt: Viên ngọc Ẩn giấu','discoverLocalEats'=>'Khám phá Ẩm thực','location'=>'Vị trí','exploreCity'=>'Khám phá Thành phố Đà Lạt','mapDescription'=>'Bản đồ tương tác các Địa điểm & Điểm tham quan' ),
			'detail' => array( 'openNow'=>'Đang mở cửa','closed'=>'Đã đóng cửa','about'=>'Giới thiệu','aiTip'=>'Mẹo từ AI','location'=>'Vị trí','hours'=>'Giờ mở cửa','getDirections'=>'Chỉ đường','reviews'=>'Đánh giá','writeReview'=>'Viết đánh giá','call'=>'Gọi điện','share'=>'Chia sẻ','save'=>'Lưu lại','saved'=>'Đã lưu' ),
			'weather' => array( 'title'=>'Dự báo Thời tiết','today'=>'Hôm nay','feelsLike'=>'Cảm giác như','humidity'=>'Độ ẩm','wind'=>'Gió','forecast'=>'Dự báo 5 ngày','dalatHighlands'=>'Cao nguyên Đà Lạt','currentConditions'=>'Điều kiện Hiện tại','dayForecast'=>'Dự báo Theo ngày','hourlyBreakdown'=>'Chi tiết Theo giờ','smartSuggestions'=>'Gợi ý Thông minh','outdoorAdventures'=>'Khám phá Ngoài trời','cozyIndoorRetreats'=>'Điểm đến Trong nhà','perfectDestinations'=>'Điểm đến hoàn hảo dựa trên thời tiết hiện tại','tapToSeeHourly'=>'Nhấn để xem chi tiết theo giờ','outfitGuide'=>'Hướng dẫn Trang phục','outerwear'=>'Áo khoác','top'=>'Áo','bottom'=>'Quần','warmer'=>'Ấm hơn','standard'=>'Tiêu chuẩn','cooler'=>'Mát hơn','loading'=>'Đang tải dữ liệu thời tiết...','unavailable'=>'Không có dữ liệu Thời tiết' ),
			'chat' => array( 'title'=>'Trợ lý AI Đà Lạt','greeting'=>'Xin chào! Tôi là trợ lý du lịch Đà Lạt. Bạn muốn khám phá điều gì hôm nay? 🌸','placeholder'=>'Hỏi về Đà Lạt...','loginPlaceholder'=>'Cần đăng nhập để dùng chatbot AI...','thinking'=>'Đang suy nghĩ...','loginRequired'=>'Bạn cần đăng nhập trước khi sử dụng chatbot AI.','errorProcess'=>'Xin lỗi, tôi gặp sự cố. Vui lòng thử lại!','errorConnection'=>'Không thể kết nối đến server.' ),
			'common' => array( 'loading'=>'Đang tải...','error'=>'Lỗi','retry'=>'Thử lại','cancel'=>'Hủy','confirm'=>'Xác nhận','close'=>'Đóng','seeMore'=>'Xem thêm','viewAll'=>'Xem tất cả' ),
		),
		'ko' => array(
			'nav' => array( 'home'=>'홈','weather'=>'날씨','recs'=>'AI 추천','local'=>'로컬 맛집','intro'=>'달랏','community'=>'커뮤니티' ),
			'auth' => array( 'login'=>'로그인','logout'=>'로그아웃','profile'=>'내 프로필' ),
		),
		'fr' => array(
			'nav' => array( 'home'=>'Accueil','weather'=>'Météo','recs'=>'IA Recs','local'=>'Cuisine','intro'=>'Dalat','community'=>'Communauté' ),
			'auth' => array( 'login'=>'Connexion','logout'=>'Déconnexion','profile'=>'Mon Profil' ),
		),
		'zh' => array(
			'nav' => array( 'home'=>'首页','weather'=>'天气','recs'=>'AI推荐','local'=>'美食','intro'=>'大叻','community'=>'社区' ),
			'auth' => array( 'login'=>'登录','logout'=>'退出','profile'=>'我的资料' ),
		),
	);

	return isset( $all[ $lang ] ) ? $all[ $lang ] : $all['en'];
}
