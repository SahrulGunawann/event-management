<?php


namespace Google\Service\Genomics\Resource;

use Google\Service\Genomics\Operation;
use Google\Service\Genomics\RunPipelineRequest;


class Pipelines extends \Google\Service\Resource
{
  
  public function run(RunPipelineRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('run', [$params], Operation::class);
  }
}


class_alias(Pipelines::class, 'Google_Service_Genomics_Resource_Pipelines');
