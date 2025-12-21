<?php


namespace Google\Service\Spanner;

class CreateSessionRequest extends \Google\Model
{
  protected $sessionType = Session::class;
  protected $sessionDataType = '';

  
  public function setSession(Session $session)
  {
    $this->session = $session;
  }
  
  public function getSession()
  {
    return $this->session;
  }
}


class_alias(CreateSessionRequest::class, 'Google_Service_Spanner_CreateSessionRequest');
