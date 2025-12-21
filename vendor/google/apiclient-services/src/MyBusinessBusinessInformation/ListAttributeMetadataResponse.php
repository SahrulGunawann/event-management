<?php


namespace Google\Service\MyBusinessBusinessInformation;

class ListAttributeMetadataResponse extends \Google\Collection
{
  protected $collection_key = 'attributeMetadata';
  protected $attributeMetadataType = AttributeMetadata::class;
  protected $attributeMetadataDataType = 'array';
  
  public $nextPageToken;

  
  public function setAttributeMetadata($attributeMetadata)
  {
    $this->attributeMetadata = $attributeMetadata;
  }
  
  public function getAttributeMetadata()
  {
    return $this->attributeMetadata;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListAttributeMetadataResponse::class, 'Google_Service_MyBusinessBusinessInformation_ListAttributeMetadataResponse');
