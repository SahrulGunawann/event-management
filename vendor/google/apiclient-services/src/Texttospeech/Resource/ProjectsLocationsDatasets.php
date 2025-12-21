<?php


namespace Google\Service\Texttospeech\Resource;

use Google\Service\Texttospeech\ImportDataRequest;
use Google\Service\Texttospeech\Operation;


class ProjectsLocationsDatasets extends \Google\Service\Resource
{
  
  public function import($name, ImportDataRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('import', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsDatasets::class, 'Google_Service_Texttospeech_Resource_ProjectsLocationsDatasets');
