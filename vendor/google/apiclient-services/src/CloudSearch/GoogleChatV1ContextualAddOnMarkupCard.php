<?php


namespace Google\Service\CloudSearch;

class GoogleChatV1ContextualAddOnMarkupCard extends \Google\Collection
{
  protected $collection_key = 'sections';
  protected $cardActionsType = GoogleChatV1ContextualAddOnMarkupCardCardAction::class;
  protected $cardActionsDataType = 'array';
  protected $headerType = GoogleChatV1ContextualAddOnMarkupCardCardHeader::class;
  protected $headerDataType = '';
  
  public $name;
  protected $sectionsType = GoogleChatV1ContextualAddOnMarkupCardSection::class;
  protected $sectionsDataType = 'array';

  
  public function setCardActions($cardActions)
  {
    $this->cardActions = $cardActions;
  }
  
  public function getCardActions()
  {
    return $this->cardActions;
  }
  
  public function setHeader(GoogleChatV1ContextualAddOnMarkupCardCardHeader $header)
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


class_alias(GoogleChatV1ContextualAddOnMarkupCard::class, 'Google_Service_CloudSearch_GoogleChatV1ContextualAddOnMarkupCard');
