<?php


namespace Google\Service\Classroom;

class GradebookSettings extends \Google\Collection
{
  
  public const CALCULATION_TYPE_CALCULATION_TYPE_UNSPECIFIED = 'CALCULATION_TYPE_UNSPECIFIED';
  
  public const CALCULATION_TYPE_TOTAL_POINTS = 'TOTAL_POINTS';
  
  public const CALCULATION_TYPE_WEIGHTED_CATEGORIES = 'WEIGHTED_CATEGORIES';
  
  public const DISPLAY_SETTING_DISPLAY_SETTING_UNSPECIFIED = 'DISPLAY_SETTING_UNSPECIFIED';
  
  public const DISPLAY_SETTING_SHOW_OVERALL_GRADE = 'SHOW_OVERALL_GRADE';
  
  public const DISPLAY_SETTING_HIDE_OVERALL_GRADE = 'HIDE_OVERALL_GRADE';
  
  public const DISPLAY_SETTING_SHOW_TEACHERS_ONLY = 'SHOW_TEACHERS_ONLY';
  protected $collection_key = 'gradeCategories';
  
  public $calculationType;
  
  public $displaySetting;
  protected $gradeCategoriesType = GradeCategory::class;
  protected $gradeCategoriesDataType = 'array';

  
  public function setCalculationType($calculationType)
  {
    $this->calculationType = $calculationType;
  }
  
  public function getCalculationType()
  {
    return $this->calculationType;
  }
  
  public function setDisplaySetting($displaySetting)
  {
    $this->displaySetting = $displaySetting;
  }
  
  public function getDisplaySetting()
  {
    return $this->displaySetting;
  }
  
  public function setGradeCategories($gradeCategories)
  {
    $this->gradeCategories = $gradeCategories;
  }
  
  public function getGradeCategories()
  {
    return $this->gradeCategories;
  }
}


class_alias(GradebookSettings::class, 'Google_Service_Classroom_GradebookSettings');
