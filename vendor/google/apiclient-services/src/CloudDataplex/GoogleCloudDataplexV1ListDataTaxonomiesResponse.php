<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListDataTaxonomiesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachableLocations';
  protected $dataTaxonomiesType = GoogleCloudDataplexV1DataTaxonomy::class;
  protected $dataTaxonomiesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachableLocations;

  
  public function setDataTaxonomies($dataTaxonomies)
  {
    $this->dataTaxonomies = $dataTaxonomies;
  }
  
  public function getDataTaxonomies()
  {
    return $this->dataTaxonomies;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachableLocations($unreachableLocations)
  {
    $this->unreachableLocations = $unreachableLocations;
  }
  
  public function getUnreachableLocations()
  {
    return $this->unreachableLocations;
  }
}


class_alias(GoogleCloudDataplexV1ListDataTaxonomiesResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListDataTaxonomiesResponse');
