<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedCard extends \Google\Collection
{
  protected $collection_key = 'sections';
  protected $cardActionsType = AppsDynamiteSharedCardCardAction::class;
  protected $cardActionsDataType = 'array';
  public $cardActions;
  protected $headerType = AppsDynamiteSharedCardCardHeader::class;
  protected $headerDataType = '';
  public $header;
  
  public $name;
  protected $sectionsType = AppsDynamiteSharedCardSection::class;
  protected $sectionsDataType = 'array';
  public $sections;

  
  public function setCardActions($cardActions)
  {
    $this->cardActions = $cardActions;
  }
  
  public function getCardActions()
  {
    return $this->cardActions;
  }
  
  public function setHeader(AppsDynamiteSharedCardCardHeader $header)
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


class_alias(AppsDynamiteSharedCard::class, 'Google_Service_CloudSearch_AppsDynamiteSharedCard');
