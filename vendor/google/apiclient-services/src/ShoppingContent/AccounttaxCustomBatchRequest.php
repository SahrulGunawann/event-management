<?php


namespace Google\Service\ShoppingContent;

class AccounttaxCustomBatchRequest extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = AccounttaxCustomBatchRequestEntry::class;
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


class_alias(AccounttaxCustomBatchRequest::class, 'Google_Service_ShoppingContent_AccounttaxCustomBatchRequest');
