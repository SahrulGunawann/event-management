<?php


namespace Google\Service\CloudHealthcare;

class DicomConfig extends \Google\Model
{
  
  public const FILTER_PROFILE_TAG_FILTER_PROFILE_UNSPECIFIED = 'TAG_FILTER_PROFILE_UNSPECIFIED';
  
  public const FILTER_PROFILE_MINIMAL_KEEP_LIST_PROFILE = 'MINIMAL_KEEP_LIST_PROFILE';
  
  public const FILTER_PROFILE_ATTRIBUTE_CONFIDENTIALITY_BASIC_PROFILE = 'ATTRIBUTE_CONFIDENTIALITY_BASIC_PROFILE';
  
  public const FILTER_PROFILE_KEEP_ALL_PROFILE = 'KEEP_ALL_PROFILE';
  
  public const FILTER_PROFILE_DEIDENTIFY_TAG_CONTENTS = 'DEIDENTIFY_TAG_CONTENTS';
  
  public $filterProfile;
  protected $keepListType = TagFilterList::class;
  protected $keepListDataType = '';
  protected $removeListType = TagFilterList::class;
  protected $removeListDataType = '';
  
  public $skipIdRedaction;

  
  public function setFilterProfile($filterProfile)
  {
    $this->filterProfile = $filterProfile;
  }
  
  public function getFilterProfile()
  {
    return $this->filterProfile;
  }
  
  public function setKeepList(TagFilterList $keepList)
  {
    $this->keepList = $keepList;
  }
  
  public function getKeepList()
  {
    return $this->keepList;
  }
  
  public function setRemoveList(TagFilterList $removeList)
  {
    $this->removeList = $removeList;
  }
  
  public function getRemoveList()
  {
    return $this->removeList;
  }
  
  public function setSkipIdRedaction($skipIdRedaction)
  {
    $this->skipIdRedaction = $skipIdRedaction;
  }
  
  public function getSkipIdRedaction()
  {
    return $this->skipIdRedaction;
  }
}


class_alias(DicomConfig::class, 'Google_Service_CloudHealthcare_DicomConfig');
