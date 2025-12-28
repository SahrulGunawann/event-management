<?php


namespace Google\Service\AndroidEnterprise;

class TokenPagination extends \Google\Model
{
  
  public $nextPageToken;
  
  public $previousPageToken;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPreviousPageToken($previousPageToken)
  {
    $this->previousPageToken = $previousPageToken;
  }
  
  public function getPreviousPageToken()
  {
    return $this->previousPageToken;
  }
}


class_alias(TokenPagination::class, 'Google_Service_AndroidEnterprise_TokenPagination');
