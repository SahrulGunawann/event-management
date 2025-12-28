<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1SearchCatalogResult extends \Google\Model
{
  public $linkedResource;
  public $modifyTime;
  public $relativeResourceName;
  public $searchResultSubtype;
  public $searchResultType;

  public function setLinkedResource($linkedResource)
  {
    $this->linkedResource = $linkedResource;
  }
  public function getLinkedResource()
  {
    return $this->linkedResource;
  }
  public function setModifyTime($modifyTime)
  {
    $this->modifyTime = $modifyTime;
  }
  public function getModifyTime()
  {
    return $this->modifyTime;
  }
  public function setRelativeResourceName($relativeResourceName)
  {
    $this->relativeResourceName = $relativeResourceName;
  }
  public function getRelativeResourceName()
  {
    return $this->relativeResourceName;
  }
  public function setSearchResultSubtype($searchResultSubtype)
  {
    $this->searchResultSubtype = $searchResultSubtype;
  }
  public function getSearchResultSubtype()
  {
    return $this->searchResultSubtype;
  }
  public function setSearchResultType($searchResultType)
  {
    $this->searchResultType = $searchResultType;
  }
  public function getSearchResultType()
  {
    return $this->searchResultType;
  }
}


class_alias(GoogleCloudDatacatalogV1beta1SearchCatalogResult::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1SearchCatalogResult');
