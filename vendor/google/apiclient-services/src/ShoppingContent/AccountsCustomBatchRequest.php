<?php


namespace Google\Service\ShoppingContent;

class AccountsCustomBatchRequest extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = AccountsCustomBatchRequestEntry::class;
  protected $entriesDataType = 'array';

  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
  }
}


class_alias(AccountsCustomBatchRequest::class, 'Google_Service_ShoppingContent_AccountsCustomBatchRequest');
