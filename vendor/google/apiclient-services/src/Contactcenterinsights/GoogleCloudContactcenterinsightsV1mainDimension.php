<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainDimension extends \Google\Model
{
  
  public const DIMENSION_KEY_DIMENSION_KEY_UNSPECIFIED = 'DIMENSION_KEY_UNSPECIFIED';
  
  public const DIMENSION_KEY_ISSUE = 'ISSUE';
  
  public const DIMENSION_KEY_ISSUE_NAME = 'ISSUE_NAME';
  
  public const DIMENSION_KEY_AGENT = 'AGENT';
  
  public const DIMENSION_KEY_AGENT_TEAM = 'AGENT_TEAM';
  
  public const DIMENSION_KEY_QA_QUESTION_ID = 'QA_QUESTION_ID';
  
  public const DIMENSION_KEY_QA_QUESTION_ANSWER_VALUE = 'QA_QUESTION_ANSWER_VALUE';
  
  public const DIMENSION_KEY_QA_SCORECARD_ID = 'QA_SCORECARD_ID';
  
  public const DIMENSION_KEY_CONVERSATION_PROFILE_ID = 'CONVERSATION_PROFILE_ID';
  
  public const DIMENSION_KEY_MEDIUM = 'MEDIUM';
  
  public const DIMENSION_KEY_CONVERSATIONAL_AGENTS_PLAYBOOK_ID = 'CONVERSATIONAL_AGENTS_PLAYBOOK_ID';
  
  public const DIMENSION_KEY_CONVERSATIONAL_AGENTS_PLAYBOOK_NAME = 'CONVERSATIONAL_AGENTS_PLAYBOOK_NAME';
  
  public const DIMENSION_KEY_CONVERSATIONAL_AGENTS_TOOL_ID = 'CONVERSATIONAL_AGENTS_TOOL_ID';
  
  public const DIMENSION_KEY_CONVERSATIONAL_AGENTS_TOOL_NAME = 'CONVERSATIONAL_AGENTS_TOOL_NAME';
  
  public const DIMENSION_KEY_CLIENT_SENTIMENT_CATEGORY = 'CLIENT_SENTIMENT_CATEGORY';
  
  public const DIMENSION_KEY_AGENT_VERSION_ID = 'AGENT_VERSION_ID';
  
  public const DIMENSION_KEY_AGENT_DEPLOYMENT_ID = 'AGENT_DEPLOYMENT_ID';
  
  public const DIMENSION_KEY_AGENT_ASSIST_SUPERVISOR_ID = 'AGENT_ASSIST_SUPERVISOR_ID';
  
  public const DIMENSION_KEY_LABEL_KEY = 'LABEL_KEY';
  
  public const DIMENSION_KEY_LABEL_VALUE = 'LABEL_VALUE';
  
  public const DIMENSION_KEY_LABEL_KEY_AND_VALUE = 'LABEL_KEY_AND_VALUE';
  protected $agentDimensionMetadataType = GoogleCloudContactcenterinsightsV1mainDimensionAgentDimensionMetadata::class;
  protected $agentDimensionMetadataDataType = '';
  protected $clientSentimentCategoryDimensionMetadataType = GoogleCloudContactcenterinsightsV1mainDimensionClientSentimentCategoryDimensionMetadata::class;
  protected $clientSentimentCategoryDimensionMetadataDataType = '';
  protected $conversationProfileDimensionMetadataType = GoogleCloudContactcenterinsightsV1mainDimensionConversationProfileDimensionMetadata::class;
  protected $conversationProfileDimensionMetadataDataType = '';
  protected $conversationalAgentsPlaybookDimensionMetadataType = GoogleCloudContactcenterinsightsV1mainDimensionConversationalAgentsPlaybookDimensionMetadata::class;
  protected $conversationalAgentsPlaybookDimensionMetadataDataType = '';
  protected $conversationalAgentsToolDimensionMetadataType = GoogleCloudContactcenterinsightsV1mainDimensionConversationalAgentsToolDimensionMetadata::class;
  protected $conversationalAgentsToolDimensionMetadataDataType = '';
  
  public $dimensionKey;
  protected $issueDimensionMetadataType = GoogleCloudContactcenterinsightsV1mainDimensionIssueDimensionMetadata::class;
  protected $issueDimensionMetadataDataType = '';
  protected $labelDimensionMetadataType = GoogleCloudContactcenterinsightsV1mainDimensionLabelDimensionMetadata::class;
  protected $labelDimensionMetadataDataType = '';
  protected $mediumDimensionMetadataType = GoogleCloudContactcenterinsightsV1mainDimensionMediumDimensionMetadata::class;
  protected $mediumDimensionMetadataDataType = '';
  protected $qaQuestionAnswerDimensionMetadataType = GoogleCloudContactcenterinsightsV1mainDimensionQaQuestionAnswerDimensionMetadata::class;
  protected $qaQuestionAnswerDimensionMetadataDataType = '';
  protected $qaQuestionDimensionMetadataType = GoogleCloudContactcenterinsightsV1mainDimensionQaQuestionDimensionMetadata::class;
  protected $qaQuestionDimensionMetadataDataType = '';
  protected $qaScorecardDimensionMetadataType = GoogleCloudContactcenterinsightsV1mainDimensionQaScorecardDimensionMetadata::class;
  protected $qaScorecardDimensionMetadataDataType = '';

  
  public function setAgentDimensionMetadata(GoogleCloudContactcenterinsightsV1mainDimensionAgentDimensionMetadata $agentDimensionMetadata)
  {
    $this->agentDimensionMetadata = $agentDimensionMetadata;
  }
  
  public function getAgentDimensionMetadata()
  {
    return $this->agentDimensionMetadata;
  }
  
  public function setClientSentimentCategoryDimensionMetadata(GoogleCloudContactcenterinsightsV1mainDimensionClientSentimentCategoryDimensionMetadata $clientSentimentCategoryDimensionMetadata)
  {
    $this->clientSentimentCategoryDimensionMetadata = $clientSentimentCategoryDimensionMetadata;
  }
  
  public function getClientSentimentCategoryDimensionMetadata()
  {
    return $this->clientSentimentCategoryDimensionMetadata;
  }
  
  public function setConversationProfileDimensionMetadata(GoogleCloudContactcenterinsightsV1mainDimensionConversationProfileDimensionMetadata $conversationProfileDimensionMetadata)
  {
    $this->conversationProfileDimensionMetadata = $conversationProfileDimensionMetadata;
  }
  
  public function getConversationProfileDimensionMetadata()
  {
    return $this->conversationProfileDimensionMetadata;
  }
  
  public function setConversationalAgentsPlaybookDimensionMetadata(GoogleCloudContactcenterinsightsV1mainDimensionConversationalAgentsPlaybookDimensionMetadata $conversationalAgentsPlaybookDimensionMetadata)
  {
    $this->conversationalAgentsPlaybookDimensionMetadata = $conversationalAgentsPlaybookDimensionMetadata;
  }
  
  public function getConversationalAgentsPlaybookDimensionMetadata()
  {
    return $this->conversationalAgentsPlaybookDimensionMetadata;
  }
  
  public function setConversationalAgentsToolDimensionMetadata(GoogleCloudContactcenterinsightsV1mainDimensionConversationalAgentsToolDimensionMetadata $conversationalAgentsToolDimensionMetadata)
  {
    $this->conversationalAgentsToolDimensionMetadata = $conversationalAgentsToolDimensionMetadata;
  }
  
  public function getConversationalAgentsToolDimensionMetadata()
  {
    return $this->conversationalAgentsToolDimensionMetadata;
  }
  
  public function setDimensionKey($dimensionKey)
  {
    $this->dimensionKey = $dimensionKey;
  }
  
  public function getDimensionKey()
  {
    return $this->dimensionKey;
  }
  
  public function setIssueDimensionMetadata(GoogleCloudContactcenterinsightsV1mainDimensionIssueDimensionMetadata $issueDimensionMetadata)
  {
    $this->issueDimensionMetadata = $issueDimensionMetadata;
  }
  
  public function getIssueDimensionMetadata()
  {
    return $this->issueDimensionMetadata;
  }
  
  public function setLabelDimensionMetadata(GoogleCloudContactcenterinsightsV1mainDimensionLabelDimensionMetadata $labelDimensionMetadata)
  {
    $this->labelDimensionMetadata = $labelDimensionMetadata;
  }
  
  public function getLabelDimensionMetadata()
  {
    return $this->labelDimensionMetadata;
  }
  
  public function setMediumDimensionMetadata(GoogleCloudContactcenterinsightsV1mainDimensionMediumDimensionMetadata $mediumDimensionMetadata)
  {
    $this->mediumDimensionMetadata = $mediumDimensionMetadata;
  }
  
  public function getMediumDimensionMetadata()
  {
    return $this->mediumDimensionMetadata;
  }
  
  public function setQaQuestionAnswerDimensionMetadata(GoogleCloudContactcenterinsightsV1mainDimensionQaQuestionAnswerDimensionMetadata $qaQuestionAnswerDimensionMetadata)
  {
    $this->qaQuestionAnswerDimensionMetadata = $qaQuestionAnswerDimensionMetadata;
  }
  
  public function getQaQuestionAnswerDimensionMetadata()
  {
    return $this->qaQuestionAnswerDimensionMetadata;
  }
  
  public function setQaQuestionDimensionMetadata(GoogleCloudContactcenterinsightsV1mainDimensionQaQuestionDimensionMetadata $qaQuestionDimensionMetadata)
  {
    $this->qaQuestionDimensionMetadata = $qaQuestionDimensionMetadata;
  }
  
  public function getQaQuestionDimensionMetadata()
  {
    return $this->qaQuestionDimensionMetadata;
  }
  
  public function setQaScorecardDimensionMetadata(GoogleCloudContactcenterinsightsV1mainDimensionQaScorecardDimensionMetadata $qaScorecardDimensionMetadata)
  {
    $this->qaScorecardDimensionMetadata = $qaScorecardDimensionMetadata;
  }
  
  public function getQaScorecardDimensionMetadata()
  {
    return $this->qaScorecardDimensionMetadata;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainDimension::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainDimension');
