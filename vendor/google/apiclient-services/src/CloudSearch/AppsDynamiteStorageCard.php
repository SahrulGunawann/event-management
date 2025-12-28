<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageCard extends \Google\Collection
{
  protected $collection_key = 'sections';
  protected $cardActionsType = AppsDynamiteStorageCardCardAction::class;
  protected $cardActionsDataType = 'array';
  protected $headerType = AppsDynamiteStorageCardCardHeader::class;
  protected $headerDataType = '';
  
  public $name;
  protected $sectionsType = AppsDynamiteStorageCardSection::class;
  protected $sectionsDataType = 'array';

  
  public function setCardActions($cardActions)
  {
    $this->cardActions = $cardActions;
  }
  
  public function getCardActions()
  {
    return $this->cardActions;
  }
  
  public function setHeader(AppsDynamiteStorageCardCardHeader $header)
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


class_alias(AppsDynamiteStorageCard::class, 'Google_Service_CloudSearch_AppsDynamiteStorageCard');
