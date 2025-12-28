<?php


namespace Google\Service\CloudTalentSolution;

class Job extends \Google\Collection
{
  
  public const JOB_LEVEL_JOB_LEVEL_UNSPECIFIED = 'JOB_LEVEL_UNSPECIFIED';
  
  public const JOB_LEVEL_ENTRY_LEVEL = 'ENTRY_LEVEL';
  
  public const JOB_LEVEL_EXPERIENCED = 'EXPERIENCED';
  
  public const JOB_LEVEL_MANAGER = 'MANAGER';
  
  public const JOB_LEVEL_DIRECTOR = 'DIRECTOR';
  
  public const JOB_LEVEL_EXECUTIVE = 'EXECUTIVE';
  
  public const POSTING_REGION_POSTING_REGION_UNSPECIFIED = 'POSTING_REGION_UNSPECIFIED';
  
  public const POSTING_REGION_ADMINISTRATIVE_AREA = 'ADMINISTRATIVE_AREA';
  
  public const POSTING_REGION_NATION = 'NATION';
  
  public const POSTING_REGION_TELECOMMUTE = 'TELECOMMUTE';
  
  public const VISIBILITY_VISIBILITY_UNSPECIFIED = 'VISIBILITY_UNSPECIFIED';
  
  public const VISIBILITY_ACCOUNT_ONLY = 'ACCOUNT_ONLY';
  
  public const VISIBILITY_SHARED_WITH_GOOGLE = 'SHARED_WITH_GOOGLE';
  
  public const VISIBILITY_SHARED_WITH_PUBLIC = 'SHARED_WITH_PUBLIC';
  protected $collection_key = 'jobBenefits';
  
  public $addresses;
  protected $applicationInfoType = ApplicationInfo::class;
  protected $applicationInfoDataType = '';
  
  public $company;
  
  public $companyDisplayName;
  protected $compensationInfoType = CompensationInfo::class;
  protected $compensationInfoDataType = '';
  protected $customAttributesType = CustomAttribute::class;
  protected $customAttributesDataType = 'map';
  
  public $degreeTypes;
  
  public $department;
  protected $derivedInfoType = JobDerivedInfo::class;
  protected $derivedInfoDataType = '';
  
  public $description;
  
  public $employmentTypes;
  
  public $incentives;
  
  public $jobBenefits;
  
  public $jobEndTime;
  
  public $jobLevel;
  
  public $jobStartTime;
  
  public $languageCode;
  
  public $name;
  
  public $postingCreateTime;
  
  public $postingExpireTime;
  
  public $postingPublishTime;
  
  public $postingRegion;
  
  public $postingUpdateTime;
  protected $processingOptionsType = ProcessingOptions::class;
  protected $processingOptionsDataType = '';
  
  public $promotionValue;
  
  public $qualifications;
  
  public $requisitionId;
  
  public $responsibilities;
  
  public $title;
  
  public $visibility;

  
  public function setAddresses($addresses)
  {
    $this->addresses = $addresses;
  }
  
  public function getAddresses()
  {
    return $this->addresses;
  }
  
  public function setApplicationInfo(ApplicationInfo $applicationInfo)
  {
    $this->applicationInfo = $applicationInfo;
  }
  
  public function getApplicationInfo()
  {
    return $this->applicationInfo;
  }
  
  public function setCompany($company)
  {
    $this->company = $company;
  }
  
  public function getCompany()
  {
    return $this->company;
  }
  
  public function setCompanyDisplayName($companyDisplayName)
  {
    $this->companyDisplayName = $companyDisplayName;
  }
  
  public function getCompanyDisplayName()
  {
    return $this->companyDisplayName;
  }
  
  public function setCompensationInfo(CompensationInfo $compensationInfo)
  {
    $this->compensationInfo = $compensationInfo;
  }
  
  public function getCompensationInfo()
  {
    return $this->compensationInfo;
  }
  
  public function setCustomAttributes($customAttributes)
  {
    $this->customAttributes = $customAttributes;
  }
  
  public function getCustomAttributes()
  {
    return $this->customAttributes;
  }
  
  public function setDegreeTypes($degreeTypes)
  {
    $this->degreeTypes = $degreeTypes;
  }
  
  public function getDegreeTypes()
  {
    return $this->degreeTypes;
  }
  
  public function setDepartment($department)
  {
    $this->department = $department;
  }
  
  public function getDepartment()
  {
    return $this->department;
  }
  
  public function setDerivedInfo(JobDerivedInfo $derivedInfo)
  {
    $this->derivedInfo = $derivedInfo;
  }
  
  public function getDerivedInfo()
  {
    return $this->derivedInfo;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEmploymentTypes($employmentTypes)
  {
    $this->employmentTypes = $employmentTypes;
  }
  
  public function getEmploymentTypes()
  {
    return $this->employmentTypes;
  }
  
  public function setIncentives($incentives)
  {
    $this->incentives = $incentives;
  }
  
  public function getIncentives()
  {
    return $this->incentives;
  }
  
  public function setJobBenefits($jobBenefits)
  {
    $this->jobBenefits = $jobBenefits;
  }
  
  public function getJobBenefits()
  {
    return $this->jobBenefits;
  }
  
  public function setJobEndTime($jobEndTime)
  {
    $this->jobEndTime = $jobEndTime;
  }
  
  public function getJobEndTime()
  {
    return $this->jobEndTime;
  }
  
  public function setJobLevel($jobLevel)
  {
    $this->jobLevel = $jobLevel;
  }
  
  public function getJobLevel()
  {
    return $this->jobLevel;
  }
  
  public function setJobStartTime($jobStartTime)
  {
    $this->jobStartTime = $jobStartTime;
  }
  
  public function getJobStartTime()
  {
    return $this->jobStartTime;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPostingCreateTime($postingCreateTime)
  {
    $this->postingCreateTime = $postingCreateTime;
  }
  
  public function getPostingCreateTime()
  {
    return $this->postingCreateTime;
  }
  
  public function setPostingExpireTime($postingExpireTime)
  {
    $this->postingExpireTime = $postingExpireTime;
  }
  
  public function getPostingExpireTime()
  {
    return $this->postingExpireTime;
  }
  
  public function setPostingPublishTime($postingPublishTime)
  {
    $this->postingPublishTime = $postingPublishTime;
  }
  
  public function getPostingPublishTime()
  {
    return $this->postingPublishTime;
  }
  
  public function setPostingRegion($postingRegion)
  {
    $this->postingRegion = $postingRegion;
  }
  
  public function getPostingRegion()
  {
    return $this->postingRegion;
  }
  
  public function setPostingUpdateTime($postingUpdateTime)
  {
    $this->postingUpdateTime = $postingUpdateTime;
  }
  
  public function getPostingUpdateTime()
  {
    return $this->postingUpdateTime;
  }
  
  public function setProcessingOptions(ProcessingOptions $processingOptions)
  {
    $this->processingOptions = $processingOptions;
  }
  
  public function getProcessingOptions()
  {
    return $this->processingOptions;
  }
  
  public function setPromotionValue($promotionValue)
  {
    $this->promotionValue = $promotionValue;
  }
  
  public function getPromotionValue()
  {
    return $this->promotionValue;
  }
  
  public function setQualifications($qualifications)
  {
    $this->qualifications = $qualifications;
  }
  
  public function getQualifications()
  {
    return $this->qualifications;
  }
  
  public function setRequisitionId($requisitionId)
  {
    $this->requisitionId = $requisitionId;
  }
  
  public function getRequisitionId()
  {
    return $this->requisitionId;
  }
  
  public function setResponsibilities($responsibilities)
  {
    $this->responsibilities = $responsibilities;
  }
  
  public function getResponsibilities()
  {
    return $this->responsibilities;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setVisibility($visibility)
  {
    $this->visibility = $visibility;
  }
  
  public function getVisibility()
  {
    return $this->visibility;
  }
}


class_alias(Job::class, 'Google_Service_CloudTalentSolution_Job');
