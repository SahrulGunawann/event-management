<?php


namespace Google\Service\AdExchangeBuyer;

class GetOrderNotesResponse extends \Google\Collection
{
  protected $collection_key = 'notes';
  protected $notesType = MarketplaceNote::class;
  protected $notesDataType = 'array';

  
  public function setNotes($notes)
  {
    $this->notes = $notes;
  }
  
  public function getNotes()
  {
    return $this->notes;
  }
}


class_alias(GetOrderNotesResponse::class, 'Google_Service_AdExchangeBuyer_GetOrderNotesResponse');
