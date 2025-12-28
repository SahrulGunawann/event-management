<?php


namespace Google\Service\HangoutsChat;

class CardWithId extends \Google\Model
{
  protected $cardType = GoogleAppsCardV1Card::class;
  protected $cardDataType = '';
  
  public $cardId;

  
  public function setCard(GoogleAppsCardV1Card $card)
  {
    $this->card = $card;
  }
  
  public function getCard()
  {
    return $this->card;
  }
  
  public function setCardId($cardId)
  {
    $this->cardId = $cardId;
  }
  
  public function getCardId()
  {
    return $this->cardId;
  }
}


class_alias(CardWithId::class, 'Google_Service_HangoutsChat_CardWithId');
