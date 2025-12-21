<?php


namespace Google\Service\CloudBuild;

class SMTPDelivery extends \Google\Collection
{
  protected $collection_key = 'recipientAddresses';
  
  public $fromAddress;
  protected $passwordType = NotifierSecretRef::class;
  protected $passwordDataType = '';
  public $password;
  
  public $port;
  
  public $recipientAddresses;
  
  public $senderAddress;
  
  public $server;

  
  public function setFromAddress($fromAddress)
  {
    $this->fromAddress = $fromAddress;
  }
  
  public function getFromAddress()
  {
    return $this->fromAddress;
  }
  
  public function setPassword(NotifierSecretRef $password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setRecipientAddresses($recipientAddresses)
  {
    $this->recipientAddresses = $recipientAddresses;
  }
  
  public function getRecipientAddresses()
  {
    return $this->recipientAddresses;
  }
  
  public function setSenderAddress($senderAddress)
  {
    $this->senderAddress = $senderAddress;
  }
  
  public function getSenderAddress()
  {
    return $this->senderAddress;
  }
  
  public function setServer($server)
  {
    $this->server = $server;
  }
  
  public function getServer()
  {
    return $this->server;
  }
}


class_alias(SMTPDelivery::class, 'Google_Service_CloudBuild_SMTPDelivery');
