<?php


namespace Google\Service\AlertCenter\Resource;

use Google\Service\AlertCenter\AlertFeedback;
use Google\Service\AlertCenter\ListAlertFeedbackResponse;


class AlertsFeedback extends \Google\Service\Resource
{
  
  public function create($alertId, AlertFeedback $postBody, $optParams = [])
  {
    $params = ['alertId' => $alertId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], AlertFeedback::class);
  }
  
  public function listAlertsFeedback($alertId, $optParams = [])
  {
    $params = ['alertId' => $alertId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAlertFeedbackResponse::class);
  }
}


class_alias(AlertsFeedback::class, 'Google_Service_AlertCenter_Resource_AlertsFeedback');
