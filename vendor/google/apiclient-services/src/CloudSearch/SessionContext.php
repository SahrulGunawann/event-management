<?php


namespace Google\Service\CloudSearch;

class SessionContext extends \Google\Model
{
  
  public $authTime;
  
  public $delegateUserId;
  
  public $dusi;
  protected $imapSessionContextType = ImapSessionContext::class;
  protected $imapSessionContextDataType = '';
  
  public $oauthLoginId;
  
  public $oauthProjectId;

  
  public function setAuthTime($authTime)
  {
    $this->authTime = $authTime;
  }
  
  public function getAuthTime()
  {
    return $this->authTime;
  }
  
  public function setDelegateUserId($delegateUserId)
  {
    $this->delegateUserId = $delegateUserId;
  }
  
  public function getDelegateUserId()
  {
    return $this->delegateUserId;
  }
  
  public function setDusi($dusi)
  {
    $this->dusi = $dusi;
  }
  
  public function getDusi()
  {
    return $this->dusi;
  }
  
  public function setImapSessionContext(ImapSessionContext $imapSessionContext)
  {
    $this->imapSessionContext = $imapSessionContext;
  }
  
  public function getImapSessionContext()
  {
    return $this->imapSessionContext;
  }
  
  public function setOauthLoginId($oauthLoginId)
  {
    $this->oauthLoginId = $oauthLoginId;
  }
  
  public function getOauthLoginId()
  {
    return $this->oauthLoginId;
  }
  
  public function setOauthProjectId($oauthProjectId)
  {
    $this->oauthProjectId = $oauthProjectId;
  }
  
  public function getOauthProjectId()
  {
    return $this->oauthProjectId;
  }
}


class_alias(SessionContext::class, 'Google_Service_CloudSearch_SessionContext');
