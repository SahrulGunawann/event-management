<?php


namespace Google\Service\CloudSearch;

class FilterUpdate extends \Google\Model
{
  protected $filterCreatedType = FilterCreated::class;
  protected $filterCreatedDataType = '';
  protected $filterDeletedType = FilterDeleted::class;
  protected $filterDeletedDataType = '';
  
  public $filterId;

  
  public function setFilterCreated(FilterCreated $filterCreated)
  {
    $this->filterCreated = $filterCreated;
  }
  
  public function getFilterCreated()
  {
    return $this->filterCreated;
  }
  
  public function setFilterDeleted(FilterDeleted $filterDeleted)
  {
    $this->filterDeleted = $filterDeleted;
  }
  
  public function getFilterDeleted()
  {
    return $this->filterDeleted;
  }
  
  public function setFilterId($filterId)
  {
    $this->filterId = $filterId;
  }
  
  public function getFilterId()
  {
    return $this->filterId;
  }
}


class_alias(FilterUpdate::class, 'Google_Service_CloudSearch_FilterUpdate');
