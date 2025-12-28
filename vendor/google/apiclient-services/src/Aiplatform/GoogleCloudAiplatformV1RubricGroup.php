<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RubricGroup extends \Google\Collection
{
  protected $collection_key = 'rubrics';
  
  public $displayName;
  
  public $groupId;
  protected $rubricsType = GoogleCloudAiplatformV1Rubric::class;
  protected $rubricsDataType = 'array';

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGroupId($groupId)
  {
    $this->groupId = $groupId;
  }
  
  public function getGroupId()
  {
    return $this->groupId;
  }
  
  public function setRubrics($rubrics)
  {
    $this->rubrics = $rubrics;
  }
  
  public function getRubrics()
  {
    return $this->rubrics;
  }
}


class_alias(GoogleCloudAiplatformV1RubricGroup::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RubricGroup');
