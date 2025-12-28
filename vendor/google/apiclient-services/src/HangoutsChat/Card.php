<?php


namespace Google\Service\HangoutsChat;

class Card extends \Google\Collection
{
  protected $collection_key = 'sections';
  protected $cardActionsType = CardAction::class;
  protected $cardActionsDataType = 'array';
  protected $headerType = CardHeader::class;
  protected $headerDataType = '';
  
  public $name;
  protected $sectionsType = Section::class;
  protected $sectionsDataType = 'array';

  
  public function setCardActions($cardActions)
  {
    $this->cardActions = $cardActions;
  }
  
  public function getCardActions()
  {
    return $this->cardActions;
  }
  
  public function setHeader(CardHeader $header)
  {
    $this->header = $header;
  }
  
  public function getHeader()
  {
    return $this->header;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSections($sections)
  {
    $this->sections = $sections;
  }
  
  public function getSections()
  {
    return $this->sections;
  }
}


class_alias(Card::class, 'Google_Service_HangoutsChat_Card');
