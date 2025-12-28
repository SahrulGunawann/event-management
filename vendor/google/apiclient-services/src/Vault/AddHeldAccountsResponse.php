<?php


namespace Google\Service\Vault;

class AddHeldAccountsResponse extends \Google\Collection
{
  protected $collection_key = 'responses';
  protected $responsesType = AddHeldAccountResult::class;
  protected $responsesDataType = 'array';

  
  public function setResponses($responses)
  {
    $this->responses = $responses;
  }
  
  public function getResponses()
  {
    return $this->responses;
  }
}


class_alias(AddHeldAccountsResponse::class, 'Google_Service_Vault_AddHeldAccountsResponse');
