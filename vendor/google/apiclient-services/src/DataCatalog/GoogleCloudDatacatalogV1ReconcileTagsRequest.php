<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1ReconcileTagsRequest extends \Google\Collection
{
  protected $collection_key = 'tags';
  
  public $forceDeleteMissing;
  
  public $tagTemplate;
  protected $tagsType = GoogleCloudDatacatalogV1Tag::class;
  protected $tagsDataType = 'array';

  
  public function setForceDeleteMissing($forceDeleteMissing)
  {
    $this->forceDeleteMissing = $forceDeleteMissing;
  }
  
  public function getForceDeleteMissing()
  {
    return $this->forceDeleteMissing;
  }
  
  public function setTagTemplate($tagTemplate)
  {
    $this->tagTemplate = $tagTemplate;
  }
  
  public function getTagTemplate()
  {
    return $this->tagTemplate;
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


class_alias(GoogleCloudDatacatalogV1ReconcileTagsRequest::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1ReconcileTagsRequest');
