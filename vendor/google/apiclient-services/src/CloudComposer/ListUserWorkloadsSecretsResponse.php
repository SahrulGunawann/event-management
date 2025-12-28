<?php


namespace Google\Service\CloudComposer;

class ListUserWorkloadsSecretsResponse extends \Google\Collection
{
  protected $collection_key = 'userWorkloadsSecrets';
  
  public $nextPageToken;
  protected $userWorkloadsSecretsType = UserWorkloadsSecret::class;
  protected $userWorkloadsSecretsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUserWorkloadsSecrets($userWorkloadsSecrets)
  {
    $this->userWorkloadsSecrets = $userWorkloadsSecrets;
  }
  
  public function getUserWorkloadsSecrets()
  {
    return $this->userWorkloadsSecrets;
  }
}


class_alias(ListUserWorkloadsSecretsResponse::class, 'Google_Service_CloudComposer_ListUserWorkloadsSecretsResponse');
