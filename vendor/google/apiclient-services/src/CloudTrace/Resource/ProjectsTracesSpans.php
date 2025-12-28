<?php


namespace Google\Service\CloudTrace\Resource;

use Google\Service\CloudTrace\Span;


class ProjectsTracesSpans extends \Google\Service\Resource
{
  
  public function createSpan($name, Span $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('createSpan', [$params], Span::class);
  }
}


class_alias(ProjectsTracesSpans::class, 'Google_Service_CloudTrace_Resource_ProjectsTracesSpans');
