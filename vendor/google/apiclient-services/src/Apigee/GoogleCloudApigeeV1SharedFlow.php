<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SharedFlow extends \Google\Collection
{
  protected $collection_key = 'revision';
  
  public $latestRevisionId;
  protected $metaDataType = GoogleCloudApigeeV1EntityMetadata::class;
  protected $metaDataDataType = '';
  
  public $name;
  
  public $revision;
  
  public $space;

  
  public function setLatestRevisionId($latestRevisionId)
  {
    $this->latestRevisionId = $latestRevisionId;
  }
  
  public function getLatestRevisionId()
  {
    return $this->latestRevisionId;
  }
  
  public function setMetaData(GoogleCloudApigeeV1EntityMetadata $metaData)
  {
    $this->metaData = $metaData;
  }
  
  public function getMetaData()
  {
    return $this->metaData;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRevision($revision)
  {
    $this->revision = $revision;
  }
  
  public function getRevision()
  {
    return $this->revision;
  }
  
  public function setSpace($space)
  {
    $this->space = $space;
  }
  
  public function getSpace()
  {
    return $this->space;
  }
}


class_alias(GoogleCloudApigeeV1SharedFlow::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SharedFlow');
