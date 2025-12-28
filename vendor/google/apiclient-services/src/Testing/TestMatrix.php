<?php


namespace Google\Service\Testing;

class TestMatrix extends \Google\Collection
{
  
  public const INVALID_MATRIX_DETAILS_INVALID_MATRIX_DETAILS_UNSPECIFIED = 'INVALID_MATRIX_DETAILS_UNSPECIFIED';
  
  public const INVALID_MATRIX_DETAILS_DETAILS_UNAVAILABLE = 'DETAILS_UNAVAILABLE';
  
  public const INVALID_MATRIX_DETAILS_MALFORMED_APK = 'MALFORMED_APK';
  
  public const INVALID_MATRIX_DETAILS_MALFORMED_TEST_APK = 'MALFORMED_TEST_APK';
  
  public const INVALID_MATRIX_DETAILS_NO_MANIFEST = 'NO_MANIFEST';
  
  public const INVALID_MATRIX_DETAILS_NO_PACKAGE_NAME = 'NO_PACKAGE_NAME';
  
  public const INVALID_MATRIX_DETAILS_INVALID_PACKAGE_NAME = 'INVALID_PACKAGE_NAME';
  
  public const INVALID_MATRIX_DETAILS_TEST_SAME_AS_APP = 'TEST_SAME_AS_APP';
  
  public const INVALID_MATRIX_DETAILS_NO_INSTRUMENTATION = 'NO_INSTRUMENTATION';
  
  public const INVALID_MATRIX_DETAILS_NO_SIGNATURE = 'NO_SIGNATURE';
  
  public const INVALID_MATRIX_DETAILS_INSTRUMENTATION_ORCHESTRATOR_INCOMPATIBLE = 'INSTRUMENTATION_ORCHESTRATOR_INCOMPATIBLE';
  
  public const INVALID_MATRIX_DETAILS_NO_TEST_RUNNER_CLASS = 'NO_TEST_RUNNER_CLASS';
  
  public const INVALID_MATRIX_DETAILS_NO_LAUNCHER_ACTIVITY = 'NO_LAUNCHER_ACTIVITY';
  
  public const INVALID_MATRIX_DETAILS_FORBIDDEN_PERMISSIONS = 'FORBIDDEN_PERMISSIONS';
  
  public const INVALID_MATRIX_DETAILS_INVALID_ROBO_DIRECTIVES = 'INVALID_ROBO_DIRECTIVES';
  
  public const INVALID_MATRIX_DETAILS_INVALID_RESOURCE_NAME = 'INVALID_RESOURCE_NAME';
  
  public const INVALID_MATRIX_DETAILS_INVALID_DIRECTIVE_ACTION = 'INVALID_DIRECTIVE_ACTION';
  
  public const INVALID_MATRIX_DETAILS_TEST_LOOP_INTENT_FILTER_NOT_FOUND = 'TEST_LOOP_INTENT_FILTER_NOT_FOUND';
  
  public const INVALID_MATRIX_DETAILS_SCENARIO_LABEL_NOT_DECLARED = 'SCENARIO_LABEL_NOT_DECLARED';
  
  public const INVALID_MATRIX_DETAILS_SCENARIO_LABEL_MALFORMED = 'SCENARIO_LABEL_MALFORMED';
  
  public const INVALID_MATRIX_DETAILS_SCENARIO_NOT_DECLARED = 'SCENARIO_NOT_DECLARED';
  
  public const INVALID_MATRIX_DETAILS_DEVICE_ADMIN_RECEIVER = 'DEVICE_ADMIN_RECEIVER';
  
  public const INVALID_MATRIX_DETAILS_MALFORMED_XC_TEST_ZIP = 'MALFORMED_XC_TEST_ZIP';
  
  public const INVALID_MATRIX_DETAILS_BUILT_FOR_IOS_SIMULATOR = 'BUILT_FOR_IOS_SIMULATOR';
  
  public const INVALID_MATRIX_DETAILS_NO_TESTS_IN_XC_TEST_ZIP = 'NO_TESTS_IN_XC_TEST_ZIP';
  
  public const INVALID_MATRIX_DETAILS_USE_DESTINATION_ARTIFACTS = 'USE_DESTINATION_ARTIFACTS';
  
  public const INVALID_MATRIX_DETAILS_TEST_NOT_APP_HOSTED = 'TEST_NOT_APP_HOSTED';
  
  public const INVALID_MATRIX_DETAILS_PLIST_CANNOT_BE_PARSED = 'PLIST_CANNOT_BE_PARSED';
  
  public const INVALID_MATRIX_DETAILS_TEST_ONLY_APK = 'TEST_ONLY_APK';
  
  public const INVALID_MATRIX_DETAILS_MALFORMED_IPA = 'MALFORMED_IPA';
  
  public const INVALID_MATRIX_DETAILS_MISSING_URL_SCHEME = 'MISSING_URL_SCHEME';
  
  public const INVALID_MATRIX_DETAILS_MALFORMED_APP_BUNDLE = 'MALFORMED_APP_BUNDLE';
  
  public const INVALID_MATRIX_DETAILS_NO_CODE_APK = 'NO_CODE_APK';
  
  public const INVALID_MATRIX_DETAILS_INVALID_INPUT_APK = 'INVALID_INPUT_APK';
  
  public const INVALID_MATRIX_DETAILS_INVALID_APK_PREVIEW_SDK = 'INVALID_APK_PREVIEW_SDK';
  
  public const INVALID_MATRIX_DETAILS_MATRIX_TOO_LARGE = 'MATRIX_TOO_LARGE';
  
  public const INVALID_MATRIX_DETAILS_TEST_QUOTA_EXCEEDED = 'TEST_QUOTA_EXCEEDED';
  
  public const INVALID_MATRIX_DETAILS_SERVICE_NOT_ACTIVATED = 'SERVICE_NOT_ACTIVATED';
  
  public const INVALID_MATRIX_DETAILS_UNKNOWN_PERMISSION_ERROR = 'UNKNOWN_PERMISSION_ERROR';
  
  public const OUTCOME_SUMMARY_OUTCOME_SUMMARY_UNSPECIFIED = 'OUTCOME_SUMMARY_UNSPECIFIED';
  
  public const OUTCOME_SUMMARY_SUCCESS = 'SUCCESS';
  
  public const OUTCOME_SUMMARY_FAILURE = 'FAILURE';
  
  public const OUTCOME_SUMMARY_INCONCLUSIVE = 'INCONCLUSIVE';
  
  public const OUTCOME_SUMMARY_SKIPPED = 'SKIPPED';
  
  public const STATE_TEST_STATE_UNSPECIFIED = 'TEST_STATE_UNSPECIFIED';
  
  public const STATE_VALIDATING = 'VALIDATING';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_FINISHED = 'FINISHED';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_UNSUPPORTED_ENVIRONMENT = 'UNSUPPORTED_ENVIRONMENT';
  
  public const STATE_INCOMPATIBLE_ENVIRONMENT = 'INCOMPATIBLE_ENVIRONMENT';
  
  public const STATE_INCOMPATIBLE_ARCHITECTURE = 'INCOMPATIBLE_ARCHITECTURE';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_INVALID = 'INVALID';
  protected $collection_key = 'testExecutions';
  protected $clientInfoType = ClientInfo::class;
  protected $clientInfoDataType = '';
  protected $environmentMatrixType = EnvironmentMatrix::class;
  protected $environmentMatrixDataType = '';
  protected $extendedInvalidMatrixDetailsType = MatrixErrorDetail::class;
  protected $extendedInvalidMatrixDetailsDataType = 'array';
  
  public $failFast;
  
  public $flakyTestAttempts;
  
  public $invalidMatrixDetails;
  
  public $outcomeSummary;
  
  public $projectId;
  protected $resultStorageType = ResultStorage::class;
  protected $resultStorageDataType = '';
  
  public $state;
  protected $testExecutionsType = TestExecution::class;
  protected $testExecutionsDataType = 'array';
  
  public $testMatrixId;
  protected $testSpecificationType = TestSpecification::class;
  protected $testSpecificationDataType = '';
  
  public $timestamp;

  
  public function setClientInfo(ClientInfo $clientInfo)
  {
    $this->clientInfo = $clientInfo;
  }
  
  public function getClientInfo()
  {
    return $this->clientInfo;
  }
  
  public function setEnvironmentMatrix(EnvironmentMatrix $environmentMatrix)
  {
    $this->environmentMatrix = $environmentMatrix;
  }
  
  public function getEnvironmentMatrix()
  {
    return $this->environmentMatrix;
  }
  
  public function setExtendedInvalidMatrixDetails($extendedInvalidMatrixDetails)
  {
    $this->extendedInvalidMatrixDetails = $extendedInvalidMatrixDetails;
  }
  
  public function getExtendedInvalidMatrixDetails()
  {
    return $this->extendedInvalidMatrixDetails;
  }
  
  public function setFailFast($failFast)
  {
    $this->failFast = $failFast;
  }
  
  public function getFailFast()
  {
    return $this->failFast;
  }
  
  public function setFlakyTestAttempts($flakyTestAttempts)
  {
    $this->flakyTestAttempts = $flakyTestAttempts;
  }
  
  public function getFlakyTestAttempts()
  {
    return $this->flakyTestAttempts;
  }
  
  public function setInvalidMatrixDetails($invalidMatrixDetails)
  {
    $this->invalidMatrixDetails = $invalidMatrixDetails;
  }
  
  public function getInvalidMatrixDetails()
  {
    return $this->invalidMatrixDetails;
  }
  
  public function setOutcomeSummary($outcomeSummary)
  {
    $this->outcomeSummary = $outcomeSummary;
  }
  
  public function getOutcomeSummary()
  {
    return $this->outcomeSummary;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setResultStorage(ResultStorage $resultStorage)
  {
    $this->resultStorage = $resultStorage;
  }
  
  public function getResultStorage()
  {
    return $this->resultStorage;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTestExecutions($testExecutions)
  {
    $this->testExecutions = $testExecutions;
  }
  
  public function getTestExecutions()
  {
    return $this->testExecutions;
  }
  
  public function setTestMatrixId($testMatrixId)
  {
    $this->testMatrixId = $testMatrixId;
  }
  
  public function getTestMatrixId()
  {
    return $this->testMatrixId;
  }
  
  public function setTestSpecification(TestSpecification $testSpecification)
  {
    $this->testSpecification = $testSpecification;
  }
  
  public function getTestSpecification()
  {
    return $this->testSpecification;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
}


class_alias(TestMatrix::class, 'Google_Service_Testing_TestMatrix');
