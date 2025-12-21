<?php


namespace Google\Service\AnalyticsHub\Resource;

use Google\Service\AnalyticsHub\AnalyticshubEmpty;
use Google\Service\AnalyticsHub\ApproveQueryTemplateRequest;
use Google\Service\AnalyticsHub\ListQueryTemplatesResponse;
use Google\Service\AnalyticsHub\QueryTemplate;
use Google\Service\AnalyticsHub\SubmitQueryTemplateRequest;


class ProjectsLocationsDataExchangesQueryTemplates extends \Google\Service\Resource
{
  
  public function approve($name, ApproveQueryTemplateRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('approve', [$params], QueryTemplate::class);
  }
  
  public function create($parent, QueryTemplate $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], QueryTemplate::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], AnalyticshubEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], QueryTemplate::class);
  }
  
  public function listProjectsLocationsDataExchangesQueryTemplates($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListQueryTemplatesResponse::class);
  }
  
  public function patch($name, QueryTemplate $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], QueryTemplate::class);
  }
  
  public function submit($name, SubmitQueryTemplateRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('submit', [$params], QueryTemplate::class);
  }
}


class_alias(ProjectsLocationsDataExchangesQueryTemplates::class, 'Google_Service_AnalyticsHub_Resource_ProjectsLocationsDataExchangesQueryTemplates');
