<?php


namespace Google\Service\ResourceSettings;

class GoogleCloudResourcesettingsV1ValueStringSet extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $values;

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudResourcesettingsV1ValueStringSet::class, 'Google_Service_ResourceSettings_GoogleCloudResourcesettingsV1ValueStringSet');
