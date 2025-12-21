<?php


namespace Google\Service\CloudSearch;

class Card extends \Google\Collection
{
  protected $collection_key = 'sections';
  protected $cardActionsType = CardAction::class;
  protected $cardActionsDataType = 'array';
  
  public $displayStyle;
  protected $fixedFooterType = FixedFooter::class;
  protected $fixedFooterDataType = '';
  protected $headerType = CardHeader::class;
  protected $headerDataType = '';
  
  public $name;
  protected $peekCardHeaderType = CardHeader::class;
  protected $peekCardHeaderDataType = '';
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
  
  public function setDisplayStyle($displayStyle)
  {
    $this->displayStyle = $displayStyle;
  }
  
  public function getDisplayStyle()
  {
    return $this->displayStyle;
  }
  
  public function setFixedFooter(FixedFooter $fixedFooter)
  {
    $this->fixedFooter = $fixedFooter;
  }
  
  public function getFixedFooter()
  {
    return $this->fixedFooter;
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
  
  public function setPeekCardHeader(CardHeader $peekCardHeader)
  {
    $this->peekCardHeader = $peekCardHeader;
  }
  
  public function getPeekCardHeader()
  {
    return $this->peekCardHeader;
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


class_alias(Card::class, 'Google_Service_CloudSearch_Card');
