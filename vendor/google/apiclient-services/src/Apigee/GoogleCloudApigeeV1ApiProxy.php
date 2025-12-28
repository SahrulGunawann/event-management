<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ApiProxy extends \Google\Collection
{
  
  public const API_PROXY_TYPE_API_PROXY_TYPE_UNSPECIFIED = 'API_PROXY_TYPE_UNSPECIFIED';
  
  public const API_PROXY_TYPE_PROGRAMMABLE = 'PROGRAMMABLE';
  
  public const API_PROXY_TYPE_CONFIGURABLE = 'CONFIGURABLE';
  protected $collection_key = 'revision';
  
  public $apiProxyType;
  
  public $labels;
  
  public $latestRevisionId;
  protected $metaDataType = GoogleCloudApigeeV1EntityMetadata::class;
  protected $metaDataDataType = '';
  
  public $name;
  
  public $readOnly;
  
  public $revision;
  
  public $space;

  
  public function setApiProxyType($apiProxyType)
  {
    $this->apiProxyType = $apiProxyType;
  }
  
  public function getApiProxyType()
  {
    return $this->apiProxyType;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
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
  
  public function setReadOnly($readOnly)
  {
    $this->readOnly = $readOnly;
  }
  
  public function getReadOnly()
  {
    return $this->readOnly;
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


class_alias(GoogleCloudApigeeV1ApiProxy::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ApiProxy');
