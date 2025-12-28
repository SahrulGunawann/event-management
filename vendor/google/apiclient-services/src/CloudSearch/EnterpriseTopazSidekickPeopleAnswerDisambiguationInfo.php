<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickPeopleAnswerDisambiguationInfo extends \Google\Collection
{
  protected $collection_key = 'disambiguation';
  protected $disambiguationType = EnterpriseTopazSidekickPeopleAnswerDisambiguationInfoDisambiguationPerson::class;
  protected $disambiguationDataType = 'array';
  
  public $name;

  
  public function setDisambiguation($disambiguation)
  {
    $this->disambiguation = $disambiguation;
  }
  
  public function getDisambiguation()
  {
    return $this->disambiguation;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(EnterpriseTopazSidekickPeopleAnswerDisambiguationInfo::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickPeopleAnswerDisambiguationInfo');
