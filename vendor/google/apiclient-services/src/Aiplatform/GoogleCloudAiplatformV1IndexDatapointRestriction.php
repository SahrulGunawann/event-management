<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1IndexDatapointRestriction extends \Google\Collection
{
  protected $collection_key = 'denyList';
  
  public $allowList;
  
  public $denyList;
  
  public $namespace;

  
  public function setAllowList($allowList)
  {
    $this->allowList = $allowList;
  }
  
  public function getAllowList()
  {
    return $this->allowList;
  }
  
  public function setDenyList($denyList)
  {
    $this->denyList = $denyList;
  }
  
  public function getDenyList()
  {
    return $this->denyList;
  }
  
  public function setNamespace($namespace)
  {
    $this->namespace = $namespace;
  }
  
  public function getNamespace()
  {
    return $this->namespace;
  }
}


class_alias(GoogleCloudAiplatformV1IndexDatapointRestriction::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1IndexDatapointRestriction');
