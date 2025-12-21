<?php


namespace Google\Service\ResourceSettings;

class GoogleCloudResourcesettingsV1ValueStringMap extends \Google\Model
{
  
  public $mappings;

  
  public function setMappings($mappings)
  {
    $this->mappings = $mappings;
  }
  
  public function getMappings()
  {
    return $this->mappings;
  }
}


class_alias(GoogleCloudResourcesettingsV1ValueStringMap::class, 'Google_Service_ResourceSettings_GoogleCloudResourcesettingsV1ValueStringMap');
