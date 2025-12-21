<?php


namespace Google\Service\CloudIdentity;

class ListIdpCredentialsResponse extends \Google\Collection
{
  protected $collection_key = 'idpCredentials';
  protected $idpCredentialsType = IdpCredential::class;
  protected $idpCredentialsDataType = 'array';
  
  public $nextPageToken;

  
  public function setIdpCredentials($idpCredentials)
  {
    $this->idpCredentials = $idpCredentials;
  }
  
  public function getIdpCredentials()
  {
    return $this->idpCredentials;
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


class_alias(ListIdpCredentialsResponse::class, 'Google_Service_CloudIdentity_ListIdpCredentialsResponse');
