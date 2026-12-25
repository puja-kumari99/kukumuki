//blank line is required
app.controller('ctrl_sitemap',function($scope,$http){
	$http.get('login/check_valid_session').success (function(data) {if(data!=1){window.location.assign('<?=site_url("login")?>');}});

	$scope.info = null;
	$scope.busy = false;

	$http.get('sitemap/get_data').success(function(d){ $scope.info = d; });

	$scope.update = function(){
		$scope.busy = true;
		$http.get('sitemap/update').success(function(d){
			$scope.busy = false;
			$scope.info = d;
			if(d.ok){ messages("success", "Updated!", d.message, 3500); }
			else { messages("danger", "Error!", d.message, 5000); }
		}).error(function(){ $scope.busy = false; messages("danger", "Error!", "Server error.", 3000); });
	};
});
