<?php


namespace Google\Service\Gmail;

class ListDelegatesResponse extends \Google\Collection
{
  protected $collection_key = 'delegates';
  protected $delegatesType = Delegate::class;
  protected $delegatesDataType = 'array';

  
  public function setDelegates($delegates)
  {
    $this->delegates = $delegates;
  }
  
  public function getDelegates()
  {
    return $this->delegates;
  }
}


class_alias(ListDelegatesResponse::class, 'Google_Service_Gmail_ListDelegatesResponse');
