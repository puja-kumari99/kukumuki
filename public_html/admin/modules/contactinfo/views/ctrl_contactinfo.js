//blank line is required
app.controller('ctrl_contactinfo',function($scope,$http){
	$http.get('login/check_valid_session').success (function(data) {if(data!=1){window.location.assign('<?=site_url("login")?>');}});

	$scope.socials = [
		{k:'facebook', n:'Facebook', i:'fa-facebook'},
		{k:'instagram', n:'Instagram', i:'fa-instagram'},
		{k:'linkedin', n:'LinkedIn', i:'fa-linkedin'},
		{k:'youtube', n:'YouTube', i:'fa-youtube-play'},
		{k:'google', n:'Google Business Profile', i:'fa-google'}
	];
	$scope.f = null;
	$scope.saving = false;
	$scope.msg = '';

	$http.get('contactinfo/get_data').success(function(d){ $scope.f = d; });

	$scope.save = function(){
		$scope.saving = true; $scope.msg = '';
		var p = {};
		angular.forEach($scope.f, function(v, k){
			if(k.indexOf('show_') === 0) p[k] = v ? '1' : '0'; else p[k] = v;
		});
		$http.post('contactinfo/save', $.param(p), {headers: {'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'}})
		.success(function(data){
			$scope.saving = false;
			data = (data || '').toString().trim();
			if(data === '1'){ messages("success", "Saved!", "Contact details updated on the website.", 3000); }
			else { messages("warning", "Warning!", data, 4000); }
		}).error(function(){ $scope.saving = false; messages("warning", "Warning!", "Server error.", 3000); });
	};
});
