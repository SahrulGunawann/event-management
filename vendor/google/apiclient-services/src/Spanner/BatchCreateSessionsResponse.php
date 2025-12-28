<?php


namespace Google\Service\Spanner;

class BatchCreateSessionsResponse extends \Google\Collection
{
  protected $collection_key = 'session';
  protected $sessionType = Session::class;
  protected $sessionDataType = 'array';

  
  public function setSession($session)
  {
    $this->session = $session;
  }
  
  public function getSession()
  {
    return $this->session;
  }
}


class_alias(BatchCreateSessionsResponse::class, 'Google_Service_Spanner_BatchCreateSessionsResponse');
