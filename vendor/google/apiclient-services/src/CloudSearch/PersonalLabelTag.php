<?php


namespace Google\Service\CloudSearch;

class PersonalLabelTag extends \Google\Model
{
  
  public $labelId;

  
  public function setLabelId($labelId)
  {
    $this->labelId = $labelId;
  }
  
  public function getLabelId()
  {
    return $this->labelId;
  }
}


class_alias(PersonalLabelTag::class, 'Google_Service_CloudSearch_PersonalLabelTag');
