<?php


namespace Google\Service\Books;

class BooksVolumesRecommendedRateResponse extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "consistencyToken" => "consistency_token",
  ];
  
  public $consistencyToken;

  
  public function setConsistencyToken($consistencyToken)
  {
    $this->consistencyToken = $consistencyToken;
  }
  
  public function getConsistencyToken()
  {
    return $this->consistencyToken;
  }
}


class_alias(BooksVolumesRecommendedRateResponse::class, 'Google_Service_Books_BooksVolumesRecommendedRateResponse');
