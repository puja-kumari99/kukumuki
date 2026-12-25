//blank line is required
app.controller('ctrl_enquiries',function($scope,$http){
	$http.get('login/check_valid_session').success (function(data) {if(data!=1){window.location.assign('<?=site_url("login")?>');}});

	$scope.sources = ['Quick Callback Form','Get a Quote Popup','Service Page','Contact Page'];
	$scope.search_text = "";
	$scope.sourceFilter = "";
	$scope.statusFilter = "";
	$scope.dateFilter = "";
	$scope.limit = 24;
	$scope.sel = null;

	$scope.loader=function(){
		$http.get("contact/view_enquiries").success(function(data){
			$scope.datadb=data;
			$scope.datadb.forEach(function(x){
				x.status = x.status || 'not_converted';
				x.drop_reason = x.drop_reason || '';
			});
		});
	};
	$scope.loader();

	$scope.sourceClass = function(s){
		return {'Quick Callback Form':'src-blue','Get a Quote Popup':'src-purple','Service Page':'src-green','Contact Page':'src-orange'}[s] || 'src-grey';
	};

	$scope.count = function(src){
		return ($scope.datadb || []).filter(function(x){ return !src || x.source === src; }).length;
	};

	$scope.enquiryFilter = function(item){
		if($scope.sourceFilter && item.source !== $scope.sourceFilter) return false;
		if($scope.statusFilter && item.status !== $scope.statusFilter) return false;
		if($scope.dateFilter){
			var d = new Date((item.timestamp || '').replace(' ', 'T'));
			if(!isNaN(d.getTime())){
				var now = new Date();
				if($scope.dateFilter === "today" && d.toDateString() !== now.toDateString()) return false;
				if($scope.dateFilter === "this_month" && (d.getMonth() !== now.getMonth() || d.getFullYear() !== now.getFullYear())) return false;
				if($scope.dateFilter === "this_year" && d.getFullYear() !== now.getFullYear()) return false;
			}
		}
		var q = ($scope.search_text || '').toLowerCase();
		if(q){
			var hay = [item.name,item.phone,item.email,item.service,item.msg,item.source].join(' ').toLowerCase();
			if(hay.indexOf(q) === -1) return false;
		}
		return true;
	};

	$scope.waLink = function(phone){
		var p = (phone || '').replace(/\D/g,'');
		if(p.length === 10) p = '91' + p;
		return 'https://wa.me/' + p;
	};

	$scope.openDetails = function(item){ $scope.sel = item; document.body.classList.add('enq-modal-open'); };
	$scope.closeDetails = function(){ $scope.sel = null; document.body.classList.remove('enq-modal-open'); };
	$scope.$on('$destroy', function(){ document.body.classList.remove('enq-modal-open'); });

	$scope.updateEnquiry=function(item){
		if(item.status === 'converted') item.drop_reason = '';
		var payload = $.param({id: item.id, status: item.status, drop_reason: item.drop_reason});
		$http.post("contact/update_enquiry", payload, {
			headers: {'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'}
		}).success(function(data){
			data = (data || '').toString().trim();
			if(data!="1" && data!="0"){
				messages("warning", "Warning!", data, 3000);
			}
		});
	};

	$scope.deleteEnquiry = function(id) {
		if (confirm("Are you sure you want to delete this enquiry?")) {
			$http.get("contact/delete_enquiry?id=" + id).success(function(data) {
				if (data.toString().trim() == "1") {
					$scope.closeDetails();
					$scope.loader();
				} else {
					messages("warning", "Warning!", "Failed to delete enquiry.", 3000);
				}
			});
		}
	};
});
