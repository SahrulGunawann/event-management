<?php


namespace Google\Service\CloudSearch;

class DataSource extends \Google\Collection
{
  protected $collection_key = 'operationIds';
  
  public $disableModifications;
  
  public $disableServing;
  
  public $displayName;
  
  public $indexingServiceAccounts;
  protected $itemsVisibilityType = GSuitePrincipal::class;
  protected $itemsVisibilityDataType = 'array';
  
  public $name;
  
  public $operationIds;
  
  public $returnThumbnailUrls;
  
  public $shortName;

  
  public function setDisableModifications($disableModifications)
  {
    $this->disableModifications = $disableModifications;
  }
  
  public function getDisableModifications()
  {
    return $this->disableModifications;
  }
  
  public function setDisableServing($disableServing)
  {
    $this->disableServing = $disableServing;
  }
  
  public function getDisableServing()
  {
    return $this->disableServing;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setIndexingServiceAccounts($indexingServiceAccounts)
  {
    $this->indexingServiceAccounts = $indexingServiceAccounts;
  }
  
  public function getIndexingServiceAccounts()
  {
    return $this->indexingServiceAccounts;
  }
  
  public function setItemsVisibility($itemsVisibility)
  {
    $this->itemsVisibility = $itemsVisibility;
  }
  
  public function getItemsVisibility()
  {
    return $this->itemsVisibility;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOperationIds($operationIds)
  {
    $this->operationIds = $operationIds;
  }
  
  public function getOperationIds()
  {
    return $this->operationIds;
  }
  
  public function setReturnThumbnailUrls($returnThumbnailUrls)
  {
    $this->returnThumbnailUrls = $returnThumbnailUrls;
  }
  
  public function getReturnThumbnailUrls()
  {
    return $this->returnThumbnailUrls;
  }
  
  public function setShortName($shortName)
  {
    $this->shortName = $shortName;
  }
  
  public function getShortName()
  {
    return $this->shortName;
  }
}


class_alias(DataSource::class, 'Google_Service_CloudSearch_DataSource');
