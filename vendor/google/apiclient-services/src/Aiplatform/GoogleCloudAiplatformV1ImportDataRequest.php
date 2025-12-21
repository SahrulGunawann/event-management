<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ImportDataRequest extends \Google\Collection
{
  protected $collection_key = 'importConfigs';
  protected $importConfigsType = GoogleCloudAiplatformV1ImportDataConfig::class;
  protected $importConfigsDataType = 'array';

  
  public function setImportConfigs($importConfigs)
  {
    $this->importConfigs = $importConfigs;
  }
  
  public function getImportConfigs()
  {
    return $this->importConfigs;
  }
}


class_alias(GoogleCloudAiplatformV1ImportDataRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ImportDataRequest');
