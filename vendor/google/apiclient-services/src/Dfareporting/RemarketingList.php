<?php


namespace Google\Service\Dfareporting;

class RemarketingList extends \Google\Model
{
  
  public const LIST_SOURCE_REMARKETING_LIST_SOURCE_OTHER = 'REMARKETING_LIST_SOURCE_OTHER';
  
  public const LIST_SOURCE_REMARKETING_LIST_SOURCE_ADX = 'REMARKETING_LIST_SOURCE_ADX';
  
  public const LIST_SOURCE_REMARKETING_LIST_SOURCE_DFP = 'REMARKETING_LIST_SOURCE_DFP';
  
  public const LIST_SOURCE_REMARKETING_LIST_SOURCE_XFP = 'REMARKETING_LIST_SOURCE_XFP';
  
  public const LIST_SOURCE_REMARKETING_LIST_SOURCE_DFA = 'REMARKETING_LIST_SOURCE_DFA';
  
  public const LIST_SOURCE_REMARKETING_LIST_SOURCE_GA = 'REMARKETING_LIST_SOURCE_GA';
  
  public const LIST_SOURCE_REMARKETING_LIST_SOURCE_YOUTUBE = 'REMARKETING_LIST_SOURCE_YOUTUBE';
  
  public const LIST_SOURCE_REMARKETING_LIST_SOURCE_DBM = 'REMARKETING_LIST_SOURCE_DBM';
  
  public const LIST_SOURCE_REMARKETING_LIST_SOURCE_GPLUS = 'REMARKETING_LIST_SOURCE_GPLUS';
  
  public const LIST_SOURCE_REMARKETING_LIST_SOURCE_DMP = 'REMARKETING_LIST_SOURCE_DMP';
  
  public const LIST_SOURCE_REMARKETING_LIST_SOURCE_PLAY_STORE = 'REMARKETING_LIST_SOURCE_PLAY_STORE';
  
  public $accountId;
  
  public $active;
  
  public $advertiserId;
  protected $advertiserIdDimensionValueType = DimensionValue::class;
  protected $advertiserIdDimensionValueDataType = '';
  
  public $description;
  
  public $id;
  
  public $kind;
  
  public $lifeSpan;
  protected $listPopulationRuleType = ListPopulationRule::class;
  protected $listPopulationRuleDataType = '';
  
  public $listSize;
  
  public $listSource;
  
  public $name;
  
  public $subaccountId;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setActive($active)
  {
    $this->active = $active;
  }
  
  public function getActive()
  {
    return $this->active;
  }
  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setAdvertiserIdDimensionValue(DimensionValue $advertiserIdDimensionValue)
  {
    $this->advertiserIdDimensionValue = $advertiserIdDimensionValue;
  }
  
  public function getAdvertiserIdDimensionValue()
  {
    return $this->advertiserIdDimensionValue;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLifeSpan($lifeSpan)
  {
    $this->lifeSpan = $lifeSpan;
  }
  
  public function getLifeSpan()
  {
    return $this->lifeSpan;
  }
  
  public function setListPopulationRule(ListPopulationRule $listPopulationRule)
  {
    $this->listPopulationRule = $listPopulationRule;
  }
  
  public function getListPopulationRule()
  {
    return $this->listPopulationRule;
  }
  
  public function setListSize($listSize)
  {
    $this->listSize = $listSize;
  }
  
  public function getListSize()
  {
    return $this->listSize;
  }
  
  public function setListSource($listSource)
  {
    $this->listSource = $listSource;
  }
  
  public function getListSource()
  {
    return $this->listSource;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSubaccountId($subaccountId)
  {
    $this->subaccountId = $subaccountId;
  }
  
  public function getSubaccountId()
  {
    return $this->subaccountId;
  }
}


class_alias(RemarketingList::class, 'Google_Service_Dfareporting_RemarketingList');
