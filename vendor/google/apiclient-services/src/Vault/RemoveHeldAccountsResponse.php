<?php


namespace Google\Service\Vault;

class RemoveHeldAccountsResponse extends \Google\Collection
{
  protected $collection_key = 'statuses';
  protected $statusesType = Status::class;
  protected $statusesDataType = 'array';

  
  public function setStatuses($statuses)
  {
    $this->statuses = $statuses;
  }
  
  public function getStatuses()
  {
    return $this->statuses;
  }
}


class_alias(RemoveHeldAccountsResponse::class, 'Google_Service_Vault_RemoveHeldAccountsResponse');
