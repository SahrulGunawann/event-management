<?php


namespace Google\Service\OracleDatabase;

class DatabaseConnectionStringProfile extends \Google\Model
{
  
  public const CONSUMER_GROUP_CONSUMER_GROUP_UNSPECIFIED = 'CONSUMER_GROUP_UNSPECIFIED';
  
  public const CONSUMER_GROUP_HIGH = 'HIGH';
  
  public const CONSUMER_GROUP_MEDIUM = 'MEDIUM';
  
  public const CONSUMER_GROUP_LOW = 'LOW';
  
  public const CONSUMER_GROUP_TP = 'TP';
  
  public const CONSUMER_GROUP_TPURGENT = 'TPURGENT';
  
  public const HOST_FORMAT_HOST_FORMAT_UNSPECIFIED = 'HOST_FORMAT_UNSPECIFIED';
  
  public const HOST_FORMAT_FQDN = 'FQDN';
  
  public const HOST_FORMAT_IP = 'IP';
  
  public const PROTOCOL_PROTOCOL_UNSPECIFIED = 'PROTOCOL_UNSPECIFIED';
  
  public const PROTOCOL_TCP = 'TCP';
  
  public const PROTOCOL_TCPS = 'TCPS';
  
  public const SESSION_MODE_SESSION_MODE_UNSPECIFIED = 'SESSION_MODE_UNSPECIFIED';
  
  public const SESSION_MODE_DIRECT = 'DIRECT';
  
  public const SESSION_MODE_INDIRECT = 'INDIRECT';
  
  public const SYNTAX_FORMAT_SYNTAX_FORMAT_UNSPECIFIED = 'SYNTAX_FORMAT_UNSPECIFIED';
  
  public const SYNTAX_FORMAT_LONG = 'LONG';
  
  public const SYNTAX_FORMAT_EZCONNECT = 'EZCONNECT';
  
  public const SYNTAX_FORMAT_EZCONNECTPLUS = 'EZCONNECTPLUS';
  
  public const TLS_AUTHENTICATION_TLS_AUTHENTICATION_UNSPECIFIED = 'TLS_AUTHENTICATION_UNSPECIFIED';
  
  public const TLS_AUTHENTICATION_SERVER = 'SERVER';
  
  public const TLS_AUTHENTICATION_MUTUAL = 'MUTUAL';
  
  public $consumerGroup;
  
  public $displayName;
  
  public $hostFormat;
  
  public $isRegional;
  
  public $protocol;
  
  public $sessionMode;
  
  public $syntaxFormat;
  
  public $tlsAuthentication;
  
  public $value;

  
  public function setConsumerGroup($consumerGroup)
  {
    $this->consumerGroup = $consumerGroup;
  }
  
  public function getConsumerGroup()
  {
    return $this->consumerGroup;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setHostFormat($hostFormat)
  {
    $this->hostFormat = $hostFormat;
  }
  
  public function getHostFormat()
  {
    return $this->hostFormat;
  }
  
  public function setIsRegional($isRegional)
  {
    $this->isRegional = $isRegional;
  }
  
  public function getIsRegional()
  {
    return $this->isRegional;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
  
  public function setSessionMode($sessionMode)
  {
    $this->sessionMode = $sessionMode;
  }
  
  public function getSessionMode()
  {
    return $this->sessionMode;
  }
  
  public function setSyntaxFormat($syntaxFormat)
  {
    $this->syntaxFormat = $syntaxFormat;
  }
  
  public function getSyntaxFormat()
  {
    return $this->syntaxFormat;
  }
  
  public function setTlsAuthentication($tlsAuthentication)
  {
    $this->tlsAuthentication = $tlsAuthentication;
  }
  
  public function getTlsAuthentication()
  {
    return $this->tlsAuthentication;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(DatabaseConnectionStringProfile::class, 'Google_Service_OracleDatabase_DatabaseConnectionStringProfile');
