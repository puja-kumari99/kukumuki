//blank line is required
app.controller('ctrl_dashboard', function($scope, $http)
{
	$http.get('login/check_valid_session').success(function(data) {
		if (data != 1) {
			window.location.assign('<?=site_url("admin/login")?>');
		}
	});

	$scope.shownCount = 0;
	$scope.totalCount = 9;
	$http.get('contactinfo/get_data').success(function(d){
		var keys = ['phone','whatsapp','mail','address','facebook','instagram','linkedin','youtube','google'];
		$scope.totalCount = keys.length;
		$scope.shownCount = keys.filter(function(k){ return d['show_' + k] && d[k]; }).length;
	});

	$http.get("dashboard/fetch_cards_data").success(function(data)
	{
		$scope.blog = data['blog'] || 0;
		$scope.bookings = $scope.booking = data['bookings'] || 0;
		$scope.reviews = data['reviews'] || 0;
		$scope.recent_bookings = data['recent_bookings'] || [];
	});
});
