<?php

define("BASE_PATH", dirname(__DIR__));
require_once __DIR__ . "/database.php";
require_once BASE_PATH."/core/DataLoader.php";
require_once BASE_PATH."/ai/RagEngine.php";
require_once BASE_PATH."/core/config.php";
require_once BASE_PATH."/ai/AIClient.php";
require_once BASE_PATH."/ai/GrokClient.php";
require_once BASE_PATH."/core/constants.php";
//require_once BASE_PATH."/ai/ContextOptimizer.php";
require_once BASE_PATH."/engine/confidence.php";
require_once BASE_PATH."/ai/PromptBuilder.php";
require_once BASE_PATH."/engine/logger.php";
require_once BASE_PATH."/engine/cards.php";
require_once BASE_PATH."/engine/responsebuilder.php";
require_once BASE_PATH."/engine/searchhelper.php";
require_once BASE_PATH."/engine/search-engine.php";
require_once BASE_PATH."/engine/autocomplete.php";
require_once BASE_PATH."/engine/texthelper.php";
require_once BASE_PATH."/engine/Reasoning.php";
require_once BASE_PATH."/parsers/intents.php";
require_once BASE_PATH."/parsers/queryparser.php";
require_once BASE_PATH."/parsers/fuzzy.php";
require_once BASE_PATH."/parsers/stopwords.php";
require_once BASE_PATH."/parsers/synonyms.php";
require_once BASE_PATH."/memory/SessionMemory.php";
require_once BASE_PATH."/parsers/context.php";