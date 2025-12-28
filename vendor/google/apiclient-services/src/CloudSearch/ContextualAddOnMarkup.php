<?php


namespace Google\Service\CloudSearch;

class ContextualAddOnMarkup extends \Google\Collection
{
  protected $collection_key = 'cards';
  protected $cardsType = Card::class;
  protected $cardsDataType = 'array';
  protected $toolbarType = Toolbar::class;
  protected $toolbarDataType = '';

  
  public function setCards($cards)
  {
    $this->cards = $cards;
  }
  
  public function getCards()
  {
    return $this->cards;
  }
  
  public function setToolbar(Toolbar $toolbar)
  {
    $this->toolbar = $toolbar;
  }
  
  public function getToolbar()
  {
    return $this->toolbar;
  }
}


class_alias(ContextualAddOnMarkup::class, 'Google_Service_CloudSearch_ContextualAddOnMarkup');
