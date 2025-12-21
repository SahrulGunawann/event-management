<?php


namespace Google\Service\ShoppingContent;

class ProductViewItemIssueIssueSeverityPerDestination extends \Google\Collection
{
  protected $collection_key = 'disapprovedCountries';
  
  public $demotedCountries;
  
  public $destination;
  
  public $disapprovedCountries;

  
  public function setDemotedCountries($demotedCountries)
  {
    $this->demotedCountries = $demotedCountries;
  }
  
  public function getDemotedCountries()
  {
    return $this->demotedCountries;
  }
  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setDisapprovedCountries($disapprovedCountries)
  {
    $this->disapprovedCountries = $disapprovedCountries;
  }
  
  public function getDisapprovedCountries()
  {
    return $this->disapprovedCountries;
  }
}


class_alias(ProductViewItemIssueIssueSeverityPerDestination::class, 'Google_Service_ShoppingContent_ProductViewItemIssueIssueSeverityPerDestination');
