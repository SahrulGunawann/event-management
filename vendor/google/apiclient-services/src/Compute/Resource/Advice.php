<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\CalendarModeAdviceRequest;
use Google\Service\Compute\CalendarModeAdviceResponse;


class Advice extends \Google\Service\Resource
{
  
  public function calendarMode($project, $region, CalendarModeAdviceRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('calendarMode', [$params], CalendarModeAdviceResponse::class);
  }
}


class_alias(Advice::class, 'Google_Service_Compute_Resource_Advice');
