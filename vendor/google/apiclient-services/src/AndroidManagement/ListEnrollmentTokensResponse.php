<?php


namespace Google\Service\AndroidManagement;

class ListEnrollmentTokensResponse extends \Google\Collection
{
  protected $collection_key = 'enrollmentTokens';
  protected $enrollmentTokensType = EnrollmentToken::class;
  protected $enrollmentTokensDataType = 'array';
  
  public $nextPageToken;

  
  public function setEnrollmentTokens($enrollmentTokens)
  {
    $this->enrollmentTokens = $enrollmentTokens;
  }
  
  public function getEnrollmentTokens()
  {
    return $this->enrollmentTokens;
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


class_alias(ListEnrollmentTokensResponse::class, 'Google_Service_AndroidManagement_ListEnrollmentTokensResponse');
