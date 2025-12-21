<?php


namespace Google\Service\NetworkSecurity;

class AntivirusOverride extends \Google\Model
{
  
  public const ACTION_THREAT_ACTION_UNSPECIFIED = 'THREAT_ACTION_UNSPECIFIED';
  
  public const ACTION_DEFAULT_ACTION = 'DEFAULT_ACTION';
  
  public const ACTION_ALLOW = 'ALLOW';
  
  public const ACTION_ALERT = 'ALERT';
  
  public const ACTION_DENY = 'DENY';
  
  public const PROTOCOL_PROTOCOL_UNSPECIFIED = 'PROTOCOL_UNSPECIFIED';
  
  public const PROTOCOL_SMTP = 'SMTP';
  
  public const PROTOCOL_SMB = 'SMB';
  
  public const PROTOCOL_POP3 = 'POP3';
  
  public const PROTOCOL_IMAP = 'IMAP';
  
  public const PROTOCOL_HTTP2 = 'HTTP2';
  
  public const PROTOCOL_HTTP = 'HTTP';
  
  public const PROTOCOL_FTP = 'FTP';
  
  public $action;
  
  public $protocol;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
}


class_alias(AntivirusOverride::class, 'Google_Service_NetworkSecurity_AntivirusOverride');
