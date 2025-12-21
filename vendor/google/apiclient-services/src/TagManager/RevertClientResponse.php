<?php


namespace Google\Service\TagManager;

class RevertClientResponse extends \Google\Model
{
  protected $clientType = Client::class;
  protected $clientDataType = '';

  
  public function setClient(Client $client)
  {
    $this->client = $client;
  }
  
  public function getClient()
  {
    return $this->client;
  }
}


class_alias(RevertClientResponse::class, 'Google_Service_TagManager_RevertClientResponse');
