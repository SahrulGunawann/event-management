<?php


namespace Google\Service\CloudHealthcare;

class QueryAccessibleDataResponse extends \Google\Collection
{
  protected $collection_key = 'gcsUris';
  
  public $gcsUris;

  
  public function setGcsUris($gcsUris)
  {
    $this->gcsUris = $gcsUris;
  }
  
  public function getGcsUris()
  {
    return $this->gcsUris;
  }
}


class_alias(QueryAccessibleDataResponse::class, 'Google_Service_CloudHealthcare_QueryAccessibleDataResponse');
