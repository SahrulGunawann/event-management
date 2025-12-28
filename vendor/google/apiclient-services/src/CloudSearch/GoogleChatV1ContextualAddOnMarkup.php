<?php


namespace Google\Service\CloudSearch;

class GoogleChatV1ContextualAddOnMarkup extends \Google\Collection
{
  protected $collection_key = 'cards';
  protected $cardsType = GoogleChatV1ContextualAddOnMarkupCard::class;
  protected $cardsDataType = 'array';

  
  public function setCards($cards)
  {
    $this->cards = $cards;
  }
  
  public function getCards()
  {
    return $this->cards;
  }
}


class_alias(GoogleChatV1ContextualAddOnMarkup::class, 'Google_Service_CloudSearch_GoogleChatV1ContextualAddOnMarkup');
