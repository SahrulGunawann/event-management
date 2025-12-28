<?php


namespace Google\Service\GKEOnPrem;

class VmwareVsphereConfig extends \Google\Collection
{
  protected $collection_key = 'tags';
  
  public $datastore;
  
  public $hostGroups;
  protected $tagsType = VmwareVsphereTag::class;
  protected $tagsDataType = 'array';

  
  public function setDatastore($datastore)
  {
    $this->datastore = $datastore;
  }
  
  public function getDatastore()
  {
    return $this->datastore;
  }
  
  public function setHostGroups($hostGroups)
  {
    $this->hostGroups = $hostGroups;
  }
  
  public function getHostGroups()
  {
    return $this->hostGroups;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(VmwareVsphereConfig::class, 'Google_Service_GKEOnPrem_VmwareVsphereConfig');
