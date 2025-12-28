<?php


namespace Google\Service\Baremetalsolution;

class ListSSHKeysResponse extends \Google\Collection
{
  protected $collection_key = 'sshKeys';
  
  public $nextPageToken;
  protected $sshKeysType = SSHKey::class;
  protected $sshKeysDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSshKeys($sshKeys)
  {
    $this->sshKeys = $sshKeys;
  }
  
  public function getSshKeys()
  {
    return $this->sshKeys;
  }
}


class_alias(ListSSHKeysResponse::class, 'Google_Service_Baremetalsolution_ListSSHKeysResponse');
