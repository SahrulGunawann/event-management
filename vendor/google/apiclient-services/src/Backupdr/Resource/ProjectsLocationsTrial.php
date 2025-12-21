<?php


namespace Google\Service\Backupdr\Resource;

use Google\Service\Backupdr\EndTrialRequest;
use Google\Service\Backupdr\SubscribeTrialRequest;
use Google\Service\Backupdr\Trial;


class ProjectsLocationsTrial extends \Google\Service\Resource
{
  
  public function end($parent, EndTrialRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('end', [$params], Trial::class);
  }
  
  public function subscribe($parent, SubscribeTrialRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('subscribe', [$params], Trial::class);
  }
}


class_alias(ProjectsLocationsTrial::class, 'Google_Service_Backupdr_Resource_ProjectsLocationsTrial');
