<?php


namespace Google\Service\AdExchangeBuyer;

class AddOrderNotesResponse extends \Google\Collection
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


class_alias(AddOrderNotesResponse::class, 'Google_Service_AdExchangeBuyer_AddOrderNotesResponse');
