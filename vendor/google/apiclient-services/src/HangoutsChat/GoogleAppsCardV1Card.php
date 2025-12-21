<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1Card extends \Google\Collection
{
  
  public const DISPLAY_STYLE_DISPLAY_STYLE_UNSPECIFIED = 'DISPLAY_STYLE_UNSPECIFIED';
  
  public const DISPLAY_STYLE_PEEK = 'PEEK';
  
  public const DISPLAY_STYLE_REPLACE = 'REPLACE';
  
  public const SECTION_DIVIDER_STYLE_DIVIDER_STYLE_UNSPECIFIED = 'DIVIDER_STYLE_UNSPECIFIED';
  
  public const SECTION_DIVIDER_STYLE_SOLID_DIVIDER = 'SOLID_DIVIDER';
  
  public const SECTION_DIVIDER_STYLE_NO_DIVIDER = 'NO_DIVIDER';
  protected $collection_key = 'sections';
  protected $cardActionsType = GoogleAppsCardV1CardAction::class;
  protected $cardActionsDataType = 'array';
  
  public $displayStyle;
  protected $expressionDataType = GoogleAppsCardV1ExpressionData::class;
  protected $expressionDataDataType = 'array';
  protected $fixedFooterType = GoogleAppsCardV1CardFixedFooter::class;
  protected $fixedFooterDataType = '';
  protected $headerType = GoogleAppsCardV1CardHeader::class;
  protected $headerDataType = '';
  
  public $name;
  protected $peekCardHeaderType = GoogleAppsCardV1CardHeader::class;
  protected $peekCardHeaderDataType = '';
  
  public $sectionDividerStyle;
  protected $sectionsType = GoogleAppsCardV1Section::class;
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
  
  public function setExpressionData($expressionData)
  {
    $this->expressionData = $expressionData;
  }
  
  public function getExpressionData()
  {
    return $this->expressionData;
  }
  
  public function setFixedFooter(GoogleAppsCardV1CardFixedFooter $fixedFooter)
  {
    $this->fixedFooter = $fixedFooter;
  }
  
  public function getFixedFooter()
  {
    return $this->fixedFooter;
  }
  
  public function setHeader(GoogleAppsCardV1CardHeader $header)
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
  
  public function setPeekCardHeader(GoogleAppsCardV1CardHeader $peekCardHeader)
  {
    $this->peekCardHeader = $peekCardHeader;
  }
  
  public function getPeekCardHeader()
  {
    return $this->peekCardHeader;
  }
  
  public function setSectionDividerStyle($sectionDividerStyle)
  {
    $this->sectionDividerStyle = $sectionDividerStyle;
  }
  
  public function getSectionDividerStyle()
  {
    return $this->sectionDividerStyle;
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


class_alias(GoogleAppsCardV1Card::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1Card');
