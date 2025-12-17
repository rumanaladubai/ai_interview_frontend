-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2025 at 06:35 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ai_interview_coach`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$tyj3PhDm7zXjWHtVzg8eE.ZjZlMghtLhCytysbFDutGOEhtoDKTDW', '2025-11-29 06:43:07');

-- --------------------------------------------------------

--
-- Table structure for table `answers`
--

CREATE TABLE `answers` (
  `id` int(11) NOT NULL,
  `attempt_id` int(11) NOT NULL,
  `question_index` int(11) NOT NULL,
  `question` text NOT NULL,
  `answer` text NOT NULL,
  `ai_feedback` text DEFAULT NULL,
  `ai_score` float DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `answers`
--

INSERT INTO `answers` (`id`, `attempt_id`, `question_index`, `question`, `answer`, `ai_feedback`, `ai_score`, `created_at`) VALUES
(65, 25, 0, 'What financial metrics do you think are most critical for a company to track, and how would you implement a system to monitor them?', 'i will not', 'The answer does not address the question, failing to provide any relevant financial metrics or a plan for implementation. A stronger response would include specific metrics such as revenue growth, profit margins, or return on investment, and describe a system for tracking them, such as using financial software or establishing key performance indicators. This lack of detail and failure to engage with the question suggests a need for more preparation or understanding of financial management principles.', 0, '2025-11-24 14:03:11'),
(66, 25, 1, 'How do you stay current with changing financial regulations and legislation, and can you give an example of how you\'ve applied this knowledge in a previous role?', 'no', 'The answer is incomplete and lacks specific examples, making it difficult to assess the candidate\'s ability to stay current with changing financial regulations. To improve, the candidate should provide a detailed explanation of how they stay updated and a concrete example of applying this knowledge in a previous role. This would demonstrate their expertise and value as a candidate.', 0, '2025-11-24 14:03:31'),
(67, 25, 2, 'Can you describe a time when you had to communicate complex financial information to a non-financial stakeholder, and how did you approach the situation?', 'jedyt', 'The answer provided does not address the question, as it appears to be a random or unrelated term. To improve, the candidate should provide a specific example from their experience, explaining the situation, the approach taken to communicate complex financial information, and the outcome. This would demonstrate their ability to tailor their communication style to different audiences.', 0, '2025-11-24 14:03:36'),
(68, 25, 3, 'What steps would you take to identify and mitigate potential financial risks within an organization, and what tools or strategies would you use to support your analysis?', 'sfg', 'The answer provided does not address the question, lacking any relevant information or strategies for identifying and mitigating financial risks. A more effective response would include specific steps, such as conducting financial audits, analyzing market trends, and implementing risk management software. Additionally, mentioning tools like financial modeling, scenario planning, or risk assessment frameworks would strengthen the answer.', 0, '2025-11-24 14:03:40'),
(69, 25, 4, 'How do you balance the need for short-term financial results with the requirement for long-term strategic planning, and what role do you think a finance manager should play in shaping the company\'s overall strategy?', 'dfg', 'The answer is incomplete and lacks any relevant information to address the question. A more effective response would provide specific examples or strategies for balancing short-term financial results with long-term planning. The role of a finance manager in shaping company strategy should also be clearly outlined.', 0, '2025-11-24 14:03:43'),
(70, 25, 5, 'What experience do you have with financial planning and analysis software, and how have you used these tools to drive business decisions in the past?', 'sdrty', 'The answer does not provide any relevant information about experience with financial planning and analysis software, and does not demonstrate how these tools have been used to drive business decisions. A stronger answer would provide specific examples of software used and the impact it had on business outcomes. To improve, consider providing concrete examples and metrics to support claims.', 0, '2025-11-24 14:03:50'),
(71, 25, 6, 'Can you walk me through your process for conducting a financial analysis of a potential investment or business opportunity, and what key factors do you consider when evaluating the potential return on investment?', 'srtg', 'The answer provided does not address the question, lacking any relevant details or insights into the process of conducting a financial analysis. To improve, the candidate should provide a step-by-step explanation of their analysis process and highlight key factors they consider when evaluating potential investments. This could include discussing financial metrics, market trends, and risk assessments.', 0, '2025-11-24 14:03:53'),
(72, 25, 7, 'How would you handle a situation where the financial projections you\'ve created are not aligning with the company\'s actual performance, and what steps would you take to get back on track?', 'syg', 'The answer provided does not address the question, and it seems like a typo or an incomplete response. To improve, the candidate should provide a clear and step-by-step approach to handling discrepancies between financial projections and actual performance. This could include re-evaluating assumptions, identifying areas of variance, and implementing corrective actions.', 0, '2025-11-24 14:03:56'),
(73, 25, 8, 'What role do you think the finance function should play in driving business innovation and growth, and can you give an example of a time when you\'ve used financial insights to drive a business initiative?', 'srt', 'The answer provided does not address the question, as it only contains the string \'srt\' without any relevant or meaningful content. To improve, the candidate should provide a clear and concise explanation of the role of the finance function in driving business innovation and growth, along with a specific example from their experience. This would demonstrate their understanding of the topic and ability to apply financial insights in a practical context.', 0, '2025-11-24 14:04:01'),
(74, 25, 9, 'Can you describe your experience with financial leadership and team management, and how you would approach building and developing a high-performing finance team within an organization?', 'sfg', 'The answer is extremely brief and lacks any meaningful content, failing to provide insight into the candidate\'s experience or approach to financial leadership and team management. A more effective response would provide specific examples and details about their experience and strategies for building a high-performing finance team. To improve, the candidate should focus on delivering a clear, well-structured answer that addresses the question directly.', 0, '2025-11-24 14:04:05'),
(75, 31, 0, 'What financial metrics do you think are most critical to track for a company\'s long-term success, and how would you prioritize them in your role as finance manager?', 'ghccccjm', 'The answer provided does not address the question, as it appears to be a jumbled collection of letters without any coherent meaning or relevance to financial metrics. A more effective response would clearly identify key financial metrics such as revenue growth, profit margins, and return on investment, and explain how to prioritize them. To improve, the candidate should focus on providing specific, well-structured answers that directly address the question.', 0, '2025-11-24 14:42:30'),
(76, 31, 1, 'How would you handle a situation where the financial projections you created are not aligning with the company\'s actual performance, and what steps would you take to get back on track?', 'hgvjn', 'The answer provided does not address the question and appears to be a random string of characters. To improve, the candidate should provide a clear and concise explanation of how they would handle discrepancies between financial projections and actual performance, including specific steps they would take to rectify the situation. A well-structured answer would demonstrate the candidate\'s problem-solving skills and ability to think critically.', 0, '2025-11-24 14:42:40'),
(77, 34, 0, 'What strategies would you implement to optimize cash flow management and minimize financial risks in a rapidly changing market?', 'sh', 'The answer provided does not address the question, and it seems like a typographical error. To improve, the candidate should provide specific strategies for optimizing cash flow management, such as implementing a cash flow forecast, managing accounts receivable and payable, and maintaining an emergency fund. Additionally, they should discuss ways to minimize financial risks, like diversifying investments and hedging against market volatility.', 0, '2025-11-24 15:33:10'),
(78, 34, 1, 'How do you stay current with emerging trends and technologies in financial management, and how do you see them impacting our organization?', 'sh', 'The answer is incomplete and lacks substance, failing to provide any meaningful insight into how the candidate stays current with emerging trends and technologies in financial management. A stronger answer would include specific examples of resources, conferences, or training programs the candidate utilizes to stay informed. Additionally, the candidate should have discussed potential applications and impacts of emerging trends on the organization.', 0, '2025-11-24 15:33:15'),
(79, 34, 2, 'Can you describe a situation where you had to communicate complex financial data to a non-technical stakeholder, and how you approached the communication?', 'sfg', 'The answer is incomplete and lacks specific details about the situation and approach used to communicate complex financial data. A stronger answer would provide a clear example and explain the strategies used to simplify the information for a non-technical stakeholder. To improve, consider providing a concise and relevant anecdote.', 1, '2025-11-24 15:33:19'),
(80, 34, 3, 'What metrics or key performance indicators do you think are most important for a finance manager to track, and why?', 'sfg', 'The answer is extremely brief and lacks any meaningful content, failing to provide specific metrics or key performance indicators that a finance manager should track. A more effective response would include relevant financial metrics such as revenue growth, expense ratios, or return on investment. To improve, the candidate should provide concrete examples and explanations.', 0, '2025-11-24 15:33:22'),
(81, 34, 4, 'How would you handle a discrepancy in the financial statements, and what steps would you take to investigate and resolve the issue?', 'sfg', 'The answer is extremely brief and lacks any meaningful content, failing to address the question about handling discrepancies in financial statements. A more effective response would provide a step-by-step approach to investigating and resolving the issue. To improve, consider including specific actions, such as reviewing accounting records, identifying the source of the discrepancy, and implementing corrective measures.', 0, '2025-11-24 15:33:25'),
(82, 34, 5, 'What role do you think a finance manager should play in shaping the overall business strategy, and how do you see yourself contributing to this process?', 'sfgh', 'The answer provided does not address the question and appears to be a random string of characters. A strong answer should discuss the finance manager\'s role in shaping business strategy, such as providing financial insights and analysis to inform decision-making. To improve, the candidate should provide a clear and concise explanation of their understanding of the finance manager\'s role and how they can contribute to the process.', 0, '2025-11-24 15:33:29'),
(83, 34, 6, 'How do you prioritize and manage multiple financial projects simultaneously, such as budgeting, forecasting, and financial reporting?', 'sfg', 'The answer is incomplete and lacks specific details on how to prioritize and manage multiple financial projects. A stronger answer would provide a clear methodology, such as using the Eisenhower Matrix or Agile principles, and include examples of successful project management. To improve, consider providing a step-by-step approach to managing multiple projects.', 2, '2025-11-24 15:33:32'),
(84, 34, 7, 'Can you walk me through your process for conducting a financial analysis of a potential investment or business opportunity, and how you determine its viability?', 'sfg', 'The answer provided does not address the question, lacking any relevant details or steps for conducting a financial analysis. A stronger response would outline specific methods, such as reviewing financial statements, assessing market trends, and evaluating risk factors. To improve, the candidate should provide a clear, structured approach to financial analysis.', 0, '2025-11-24 15:33:41'),
(85, 35, 0, 'What strategies would you implement to identify and mitigate financial risks in a rapidly changing market environment as a finance manager?', 'df', 'The answer provided does not address the question, as \'df\' does not offer any strategies for identifying and mitigating financial risks. A more effective response would include specific risk management techniques, such as scenario planning, sensitivity analysis, or diversification. To improve, the candidate should provide concrete examples of risk mitigation strategies.', 0, '2025-11-24 15:42:27'),
(86, 35, 1, 'How do you stay current with changing financial regulations and ensure compliance within the organization, and can you give an example of a recent implementation?', 'adf', 'The answer provided does not address the question, lacking any relevant information on how the individual stays current with changing financial regulations or ensures compliance. A more effective response would include specific examples of resources used to stay informed and processes implemented to maintain compliance. To improve, the candidate should provide a detailed example of a recent implementation, such as adopting new software or training programs.', 0, '2025-11-24 15:42:30'),
(87, 35, 2, 'In what ways do you think a finance manager can contribute to the development of a company\'s overall business strategy, beyond just financial planning and analysis?', 'dsf', 'The answer is incomplete and lacks relevant information. A more effective response would provide specific examples of how a finance manager can contribute to business strategy, such as identifying opportunities for growth, mitigating risks, and informing key business decisions. To improve, consider providing concrete examples and explanations.', 0, '2025-11-24 15:42:33'),
(88, 35, 3, 'What methods would you use to analyze and improve the financial performance of a department or division that is underperforming, and what metrics would you use to measure success?', 'adsf', 'The answer provided does not address the question and lacks any relevant information or methods for analyzing and improving financial performance. To improve, the candidate should provide specific examples of financial metrics, such as revenue growth or cost reduction, and analytical tools, like budget variance analysis or return on investment calculations. Additionally, the candidate should outline a clear plan for implementing changes and measuring success.', 0, '2025-11-24 15:42:36'),
(89, 35, 4, 'How would you approach a situation where there is a discrepancy between the financial projections and the actual financial results, and what steps would you take to investigate and resolve the issue?', 'asdf', 'The answer provided does not address the question, and it lacks any meaningful content or insight into how to approach a discrepancy between financial projections and actual results. A more effective answer would outline specific steps, such as reviewing budget assumptions, analyzing variances, and identifying areas for improvement. To improve, consider providing a structured approach to investigating and resolving financial discrepancies.', 0, '2025-11-24 15:42:39'),
(90, 35, 5, 'Can you describe a time when you had to communicate complex financial information to a non-financial stakeholder, such as a board member or CEO, and how did you approach the situation?', 'adsf', 'The answer does not provide a clear example of communicating complex financial information to a non-financial stakeholder. A more effective response would include a specific scenario, the approach taken to simplify the information, and the outcome. To improve, consider using the STAR method to structure the answer.', 0, '2025-11-24 15:42:42'),
(91, 35, 6, 'What role do you think financial technology, such as blockchain or artificial intelligence, will play in the future of financial management, and how do you think it will impact the role of a finance manager?', 'adsf', 'The answer provided does not address the question and appears to be a random string of characters. A more effective response would provide specific examples of how financial technology, such as blockchain or artificial intelligence, will impact financial management and the role of a finance manager. To improve, the candidate should provide a clear and concise explanation of the potential applications and implications of these technologies.', 0, '2025-11-24 15:42:45'),
(92, 35, 7, 'How do you prioritize and manage multiple financial projects simultaneously, such as budgeting, forecasting, and financial reporting, and what tools or techniques do you use to stay organized and ensure timely completion?', 'dasf', 'The answer provided does not address the question and lacks any relevant information on prioritizing and managing multiple financial projects. To improve, the candidate should provide specific examples of tools or techniques they use to stay organized, such as project management software or the Eisenhower Matrix. Additionally, they should explain their approach to ensuring timely completion of projects.', 0, '2025-11-24 15:42:52'),
(93, 36, 0, 'What strategic financial initiatives would you propose to drive business growth while mitigating potential risks, and how would you measure their success?', 'xcb', 'The answer provided does not address the question, as \'xcb\' does not offer any strategic financial initiatives or methods for measuring success. A more effective response would outline specific initiatives, such as investing in new markets or implementing cost-saving measures, and detail how their success would be measured, for example, through ROI analysis or market share growth. Providing concrete examples and metrics would strengthen the answer.', 0, '2025-11-24 17:06:55'),
(94, 36, 1, 'How do you stay current with changing financial regulations and standards, and can you give an example of how you\'ve applied this knowledge in a previous role?', 'zvc', 'The answer provided does not address the question, as it lacks any relevant information about staying current with financial regulations and standards. A stronger answer would include specific examples of how the candidate stays informed and applies this knowledge in their work. To improve, the candidate should provide a clear and concise example from their experience.', 0, '2025-11-24 17:07:01'),
(95, 36, 2, 'Can you walk me through your process for conducting a financial analysis of a potential investment opportunity, including the key metrics and ratios you consider?', 'zxcv', 'The answer does not provide a clear or relevant response to the question, lacking specific details about the process for conducting a financial analysis. To improve, the candidate should provide a step-by-step explanation of their analysis process, including key metrics and ratios they consider. This would demonstrate their understanding of financial analysis and ability to apply it to investment opportunities.', 0, '2025-11-24 17:07:06'),
(96, 37, 0, 'How do you approach optimizing the performance of a slow-loading website, and what tools or techniques would you use to identify and address the bottlenecks?', 'hthjk', 'The answer provided does not address the question and lacks any relevant information or technical details. To improve, the candidate should provide a clear and structured approach to optimizing website performance, including specific tools and techniques. A good answer might discuss the use of browser developer tools, website auditing software, or performance monitoring services.', 0, '2025-11-25 04:01:33'),
(97, 40, 0, 'How do you approach optimizing the performance of a slow-loading web application, and what tools do you use to identify and resolve bottlenecks?', 'k', 'The answer is incomplete and lacks specific details on the approach to optimizing web application performance. A more effective response would describe a step-by-step methodology, including tools and techniques used to identify and resolve bottlenecks. Providing examples of relevant tools, such as browser developer tools or performance monitoring software, would also strengthen the answer.', 0, '2025-11-25 09:49:34'),
(98, 40, 1, 'What strategies would you employ to ensure the security and integrity of sensitive user data in a web application, and how do you stay up-to-date with emerging web security threats?', 'gfdf', 'The answer provided does not address the question, and it seems to be a random input. To improve, the candidate should provide specific strategies for ensuring data security, such as encryption, secure authentication, and regular security audits. Additionally, they should mention ways to stay updated with emerging threats, like following security blogs or attending web security conferences.', 0, '2025-11-25 09:49:38'),
(99, 41, 0, 'What specific skills or experiences do you think are essential for an assistant role, and how do you embody those qualities in your own work?', 'gpt', 'The answer provided does not address the question, as it only mentions \'gpt\' without explaining any relevant skills or experiences for an assistant role. To improve, the candidate should provide specific examples of skills such as communication, organization, or problem-solving, and describe how they have applied these skills in their work. This would demonstrate a clearer understanding of the role and their qualifications.', 0, '2025-11-25 12:59:35');

-- --------------------------------------------------------

--
-- Table structure for table `attempts`
--

CREATE TABLE `attempts` (
  `id` int(11) NOT NULL,
  `interview_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `started_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `finished_at` timestamp NULL DEFAULT NULL,
  `overall_score` float DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `mistakes` text DEFAULT NULL,
  `improvement_tips` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attempts`
--

INSERT INTO `attempts` (`id`, `interview_id`, `user_id`, `started_at`, `finished_at`, `overall_score`, `feedback`, `mistakes`, `improvement_tips`) VALUES
(25, 2, 3, '2025-11-24 14:02:49', '2025-11-24 14:04:08', 0, 'The candidate failed to provide relevant and meaningful answers to all questions, demonstrating a lack of understanding of financial management principles, inability to communicate complex financial information, and failure to provide specific examples from their experience. The answers were incomplete, lacked detail, and did not address the questions, suggesting a need for more preparation and understanding of financial concepts.', NULL, NULL),
(26, 2, 3, '2025-11-24 14:04:48', NULL, NULL, NULL, NULL, NULL),
(27, 2, 3, '2025-11-24 14:13:10', NULL, NULL, NULL, NULL, NULL),
(28, 2, 3, '2025-11-24 14:20:47', NULL, NULL, NULL, NULL, NULL),
(29, 2, 3, '2025-11-24 14:28:46', NULL, NULL, NULL, NULL, NULL),
(30, 2, 3, '2025-11-24 14:42:14', NULL, NULL, NULL, NULL, NULL),
(31, 2, 3, '2025-11-24 14:42:24', NULL, NULL, NULL, NULL, NULL),
(32, 2, 3, '2025-11-24 14:45:17', NULL, NULL, NULL, NULL, NULL),
(33, 2, 3, '2025-11-24 15:28:13', NULL, NULL, NULL, NULL, NULL),
(34, 2, 3, '2025-11-24 15:33:04', '2025-11-24 15:33:44', 0, 'The candidate\'s answers were consistently incomplete, lacking substance, and failed to address the questions. To improve, the candidate should provide specific examples, strategies, and explanations to demonstrate their knowledge and skills in financial management.', NULL, NULL),
(35, 2, 3, '2025-11-24 15:42:23', '2025-11-24 15:42:55', 0, 'The candidate\'s answers did not address the questions and lacked relevant information, providing no meaningful content or insight into their knowledge and experience as a finance manager. To improve, the candidate should provide specific examples, concrete explanations, and detailed scenarios to demonstrate their understanding of financial management concepts and techniques.', NULL, NULL),
(36, 2, 3, '2025-11-24 16:41:01', '2025-11-24 17:07:09', 0, 'The candidate failed to provide relevant and meaningful responses to all questions, lacking specific examples, metrics, and details about their experience and knowledge.', '[\"Failure to address the questions directly\",\"Lack of specific examples and metrics\",\"Inability to provide clear and concise explanations\"]', '[\"Provide concrete examples from experience\",\"Include specific metrics and ratios to support answers\",\"Develop a clear and concise explanation of financial concepts and processes\"]'),
(37, 4, 17, '2025-11-25 04:00:59', '2025-11-25 04:02:24', 0, 'The candidate\'s answer lacks relevant information and technical details', '[\"Failed to provide a clear approach to optimizing website performance\",\"Did not mention specific tools or techniques for identifying and addressing bottlenecks\"]', '[\"Provide a structured approach to optimizing website performance\",\"Discuss the use of specific tools and techniques, such as browser developer tools, website auditing software, or performance monitoring services\"]'),
(38, 5, 19, '2025-11-25 09:42:31', NULL, NULL, NULL, NULL, NULL),
(39, 6, 20, '2025-11-25 09:48:59', NULL, NULL, NULL, NULL, NULL),
(40, 6, 20, '2025-11-25 09:49:28', '2025-11-25 09:49:42', 0, 'The candidate\'s responses were incomplete and lacked specific details, indicating a need for improvement in providing clear and relevant answers.', '[\"Providing incomplete answers\",\"Lack of specific details and examples\",\"Failure to address the question directly\"]', '[\"Provide step-by-step methodologies and approaches to problems\",\"Include specific tools, techniques, and examples to support answers\",\"Stay up-to-date with industry developments and best practices\",\"Practice providing clear and concise answers to technical questions\"]'),
(41, 7, 22, '2025-11-25 12:59:05', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `candidate_feedback`
--

CREATE TABLE `candidate_feedback` (
  `id` int(11) NOT NULL,
  `interview_id` int(11) NOT NULL,
  `candidate_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `review` text NOT NULL,
  `tips` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `candidate_feedback`
--

INSERT INTO `candidate_feedback` (`id`, `interview_id`, `candidate_id`, `rating`, `review`, `tips`, `created_at`) VALUES
(1, 16, 31, 3, 'good', '\r\n• Try giving more structured answers.  \r\n• Add real examples from your past projects.  \r\n• Improve explanation of your thought process.  \r\n• Work on time management in your responses.\r\n            ', '2025-11-26 16:33:23'),
(2, 16, 0, 3, 'good', NULL, '2025-11-26 16:36:53'),
(3, 17, 0, 5, 'excellent', NULL, '2025-11-27 03:23:27'),
(4, 17, 0, 1, 'disgusting\r\n', NULL, '2025-11-27 03:27:26'),
(5, 18, 0, 5, 'best app for freshers and working employess to practice and improve communication\r\n', NULL, '2025-11-27 06:29:13'),
(6, 19, 0, 5, 'excellent\r\n', NULL, '2025-11-27 08:27:18'),
(7, 24, 0, 5, 'excellent', NULL, '2025-11-29 04:13:13'),
(8, 29, 0, 2, 'cffghj', NULL, '2025-11-29 05:45:19'),
(9, 30, 0, 0, '', NULL, '2025-12-03 16:43:19');

-- --------------------------------------------------------

--
-- Table structure for table `candidate_reviews`
--

CREATE TABLE `candidate_reviews` (
  `id` int(11) NOT NULL,
  `interview_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `review` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chat_history`
--

CREATE TABLE `chat_history` (
  `id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `sender` enum('user','ai') NOT NULL,
  `message` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `user_id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 31, 'robin malhotra', 'robin@gmail.om', 'good', '2025-11-26 16:46:23'),
(2, 31, 'robin malhotra', 'robin@gmail.om', 'good', '2025-11-26 16:48:04'),
(3, 31, 'robin malhotra', 'robin@gmail.om', 'good', '2025-11-26 16:51:02'),
(4, 31, 'robin malhotra', 'robin@gmail.om', 'good', '2025-11-26 16:51:44'),
(5, 36, 'vintage', 'win@gmail.com', 'good', '2025-11-27 03:20:13'),
(6, 36, 'vintage', 'win@gmail.com', 'good', '2025-11-27 03:20:35'),
(7, 37, 'sam,ata', 'samata@gmail.com', 'hiiii', '2025-11-27 06:29:45'),
(8, 52, 'azra', 'azra@123', 'welcome', '2025-12-03 16:43:59');

-- --------------------------------------------------------

--
-- Table structure for table `interviews`
--

CREATE TABLE `interviews` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `questions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`questions`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `interviews`
--

INSERT INTO `interviews` (`id`, `title`, `description`, `created_by`, `questions`, `created_at`) VALUES
(2, 'finance manager', 'finance manager', 3, '[\"What strategic financial initiatives would you implement to drive business growth and improve profitability in a rapidly changing market?\",\"How do you stay current with evolving financial regulations and trends, and can you give an example of how you\'ve applied this knowledge in a previous role?\",\"Can you describe a situation where you had to communicate complex financial data to a non-technical stakeholder, and how did you approach the communication?\",\"What metrics or key performance indicators (KPIs) do you use to measure the financial health and success of an organization, and why are they important?\",\"How would you handle a situation where there is a discrepancy in the financial reports, and what steps would you take to investigate and resolve the issue?\",\"What role do you think financial technology (fintech) will play in the future of finance, and how do you see it impacting the role of a finance manager?\",\"Can you walk me through your process for conducting a financial analysis of a potential investment opportunity, including the factors you consider and the tools you use?\",\"How do you balance the need for financial control and risk management with the need for innovation and experimentation in a business?\",\"Can you describe your experience with financial planning and budgeting software, and how have you used these tools to drive business decisions?\",\"How would you develop and implement a financial strategy to support the launch of a new product or service, including forecasting revenue and managing costs?\"]', '2025-11-24 14:02:21'),
(3, 'web', 'web development', 16, '[]', '2025-11-25 03:54:56'),
(4, 'web', 'description', 17, '[]', '2025-11-25 04:00:51'),
(5, 'web development', 'web development', 19, '[]', '2025-11-25 09:42:03'),
(6, 'web develop', 'web develop', 20, '[]', '2025-11-25 09:48:50'),
(7, 'assistent', 'assistent', 22, '[]', '2025-11-25 12:58:58'),
(8, 'web', 'web', 23, '[]', '2025-11-26 03:20:17'),
(9, 'web developer', 'web developer', 25, '[]', '2025-11-26 03:31:41'),
(10, 'senior', 'senior', 26, '[]', '2025-11-26 05:01:11'),
(11, 'assistent', 'assistent', 27, '[]', '2025-11-26 05:29:11'),
(12, 'web developer', 'web developer', 28, '[]', '2025-11-26 05:42:30'),
(13, 'web developer', 'web developer', 29, '[]', '2025-11-26 07:01:23'),
(14, 'web developer', 'web developer', 30, '[]', '2025-11-26 08:42:13'),
(15, 'web developer', 'web developer', 10, '[]', '2025-11-26 14:24:50'),
(16, 'web developer', 'web developer', 31, '[]', '2025-11-26 16:23:47'),
(17, 'accountants', 'accountants', 36, '[]', '2025-11-27 03:21:44'),
(18, 'frontend developer', 'frontend internship interview prep', 37, '[]', '2025-11-27 06:27:00'),
(19, 'teacher', 'exploring new job', 39, '[]', '2025-11-27 06:34:05'),
(20, 'web developer', 'full stack web developer', 40, '[]', '2025-11-27 08:44:43'),
(21, 'dasxzdsx', 'sxdascdasx', 40, '[]', '2025-11-27 09:24:22'),
(22, 'web developer', 'web developer', 41, '[]', '2025-11-28 10:10:17'),
(23, 'web developer', 'web developer', 42, '[]', '2025-11-28 10:35:01'),
(24, 'teacher', 'teacher', 43, '[]', '2025-11-29 04:09:17'),
(25, 'teacher', 'teacher', 43, '[]', '2025-11-29 04:09:17'),
(26, 'web developer', 'web developer', 44, '[]', '2025-11-29 04:25:16'),
(27, 'web developer', 'web developer', 45, '[]', '2025-11-29 05:33:31'),
(28, 'web developer', 'web developer', 46, '[]', '2025-11-29 05:36:57'),
(29, 'software engineer', 'software testing', 47, '[]', '2025-11-29 05:44:23'),
(30, 'architect', 'architect', 52, '[]', '2025-12-03 16:37:42'),
(31, 'designer', 'designer', 49, '[]', '2025-12-03 17:12:37'),
(32, 'fashion designer', 'fashion designer', 52, '[]', '2025-12-03 17:21:15'),
(33, 'builder', 'builder', 52, '[]', '2025-12-03 17:26:19');

-- --------------------------------------------------------

--
-- Table structure for table `interview_sessions`
--

CREATE TABLE `interview_sessions` (
  `id` int(11) NOT NULL,
  `interview_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `started_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `ended_at` timestamp NULL DEFAULT NULL,
  `progress` int(11) DEFAULT 0,
  `status` enum('active','completed') DEFAULT 'active',
  `transcript` longtext DEFAULT NULL,
  `chat_history` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `interview_sessions`
--

INSERT INTO `interview_sessions` (`id`, `interview_id`, `user_id`, `started_at`, `ended_at`, `progress`, `status`, `transcript`, `chat_history`) VALUES
(1, 19, 39, '2025-11-27 07:14:31', NULL, 0, 'active', NULL, NULL),
(2, 20, 40, '2025-11-27 08:45:11', NULL, 0, 'active', NULL, NULL),
(3, 21, 40, '2025-11-27 09:24:27', NULL, 0, 'active', NULL, NULL),
(4, 22, 41, '2025-11-28 10:10:23', NULL, 0, 'active', NULL, NULL),
(5, 23, 42, '2025-11-28 10:35:03', NULL, 0, 'active', NULL, NULL),
(6, 19, 40, '2025-11-29 03:19:30', NULL, 0, 'active', NULL, NULL),
(7, 24, 43, '2025-11-29 04:09:29', NULL, 0, 'active', NULL, NULL),
(8, 26, 44, '2025-11-29 04:25:19', NULL, 0, 'active', NULL, NULL),
(9, 27, 45, '2025-11-29 05:33:34', NULL, 0, 'active', NULL, NULL),
(10, 28, 46, '2025-11-29 05:36:59', NULL, 0, 'active', NULL, NULL),
(11, 29, 47, '2025-11-29 05:44:27', NULL, 0, 'active', NULL, NULL),
(12, 30, 52, '2025-12-03 16:37:44', NULL, 0, 'active', NULL, NULL),
(13, 31, 49, '2025-12-03 17:12:40', NULL, 0, 'active', NULL, NULL),
(14, 32, 52, '2025-12-03 17:21:20', NULL, 0, 'active', NULL, NULL),
(15, 33, 52, '2025-12-03 17:26:23', NULL, 0, 'active', NULL, NULL),
(16, 19, 52, '2025-12-03 17:27:35', NULL, 0, 'active', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `interview_transcripts`
--

CREATE TABLE `interview_transcripts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `interview_id` int(11) NOT NULL,
  `question` text NOT NULL,
  `answer` longtext NOT NULL,
  `analysis` longtext DEFAULT NULL,
  `score` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `history_json` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `interview_transcripts`
--

INSERT INTO `interview_transcripts` (`id`, `user_id`, `interview_id`, `question`, `answer`, `analysis`, `score`, `created_at`, `history_json`) VALUES
(1, 0, 15, '', '', NULL, NULL, '2025-11-26 20:26:01', '[{\"role\":\"assistant\",\"content\":\"Hello, my name is Alex, and I\'ll be conducting this interview today. I\'m excited to learn more about your qualifications and experience as a web developer. Can you start by telling me a little bit about yourself and what motivated you to become a web developer?\"},{\"role\":\"user\",\"content\":\"jhvkm\"},{\"role\":\"assistant\",\"content\":\"It seems like there was a miscommunication. That doesn\'t provide much information about your background or experience. \\nCan you tell me about a project you worked on that you\'re particularly proud of?\"},{\"role\":\"user\",\"content\":\"nmj\"},{\"role\":\"user\",\"content\":\"nmj\"},{\"role\":\"assistant\",\"content\":\"It seems like we\'re having some trouble communicating. I\'m not getting a clear understanding of your experience or qualifications. \\nCan you walk me through your process when approaching a new web development project?\"}]'),
(2, 0, 16, '', '', NULL, NULL, '2025-11-26 21:54:01', '[{\"role\":\"assistant\",\"content\":\"Hello, my name is Alex, and I\'ll be conducting this interview today. I\'m excited to learn more about your qualifications and experience as a web developer. Can you start by telling me a little bit about yourself and what motivated you to pursue a career in web development?\"},{\"role\":\"user\",\"content\":\"hm\"},{\"role\":\"assistant\",\"content\":\"It seems like you might be a bit nervous, that\'s completely okay. Can you tell me about a project you worked on that you\'re particularly proud of and what your role was in its development?\"},{\"role\":\"user\",\"content\":\"bjm,\"},{\"role\":\"user\",\"content\":\"bjm,\"},{\"role\":\"assistant\",\"content\":\"It seems like you\'re having a bit of trouble getting started. Let\'s try to break the ice, what do you think are some of the most important skills or qualities that a web developer should have to be successful?\"}]'),
(3, 0, 17, '', '', NULL, NULL, '2025-11-27 08:51:51', '[{\"role\":\"assistant\",\"content\":\"Hello, my name is Emily, and I\'ll be conducting this interview today. I\'m excited to learn more about your qualifications and experience as an accountant. Before we begin, I want to assure you that this conversation will be relaxed and informal, allowing us to have a productive discussion. Can you start by telling me what motivated you to pursue a career in accounting and what you hope to achieve in this field?\"},{\"role\":\"user\",\"content\":\"i love solving the accounting problems\"},{\"role\":\"assistant\",\"content\":\"That\'s great to hear that you enjoy solving accounting problems, it\'s a crucial skill for an accountant. \\nCan you walk me through your process when reviewing financial statements to identify potential discrepancies or areas for improvement?\"},{\"role\":\"user\",\"content\":\"every time the transaction is done we need to record it immediately so we can prepare correct statement\"},{\"role\":\"assistant\",\"content\":\"Timely and accurate recording of transactions is essential for maintaining reliable financial records.\\nCan you describe a situation where you had to reconcile a complex financial discrepancy, and how you went about resolving it?\"},{\"role\":\"user\",\"content\":\"when any employee doesnt record ,i checked every account deeply\"},{\"role\":\"user\",\"content\":\"when any employee doesnt record ,i checked every account deeply\"},{\"role\":\"assistant\",\"content\":\"It\'s good that you take initiative to review accounts thoroughly when an employee fails to record a transaction.\\nCan you tell me about your experience with financial reporting, and how you ensure that reports are accurate and submitted on time?\"}]'),
(4, 0, 18, '', '', NULL, NULL, '2025-11-27 11:57:12', '[{\"role\":\"assistant\",\"content\":\"Hi, my name is Alex, and I\'ll be conducting this frontend developer interview today. I\'ll be asking you a series of questions to get to know your experience and skills better. \\n\\nCan you start by telling me a little about yourself and what motivated you to apply for this frontend developer role?\"},{\"role\":\"user\",\"content\":\"educated educated hello i\'d educated fellow i don\'t educated fellow i don\'t want educated fellow i don\'t want any Educated fellow. I don\'t want any.\"},{\"role\":\"user\",\"content\":\"educated educated hello i\'d educated fellow i don\'t educated fellow i don\'t want educated fellow i don\'t want any Educated fellow. I don\'t want any.\"},{\"role\":\"assistant\",\"content\":\"It seems like there was a bit of a miscommunication. Let\'s try to get back on track. \\n\\nYou didn\'t quite answer the question about yourself and why you\'re interested in the frontend developer role. \\nNext question: What do you think are some of the key skills required to be a successful frontend developer?\"}]'),
(5, 0, 19, '', '', NULL, NULL, '2025-11-27 12:05:00', '[{\"role\":\"assistant\",\"content\":\"Hello, I\'m Emily, a career counselor, and I\'ll be conducting your interview today. We\'re excited to explore the possibility of you joining our educational team as a teacher. Can you start by telling me a little bit about yourself and what motivated you to pursue a career in teaching?\"},{\"role\":\"user\",\"content\":\"Myself, Amita. and my teachers motivated me to be a teacher\"},{\"role\":\"assistant\",\"content\":\"It\'s lovely that you had such positive role models. What qualities do you think are essential for a teacher to possess, especially when working with students of different backgrounds and learning styles?\"},{\"role\":\"user\",\"content\":\"Patients and communications are essential.\"},{\"role\":\"assistant\",\"content\":\"You repeated the answer, could you elaborate on how you would apply those qualities in a classroom setting, perhaps with a challenging student? \\n\\n<short feedback about their answer> \\nThis answer is a good start, but it would be great to see more specific examples or scenarios to demonstrate your understanding.\"},{\"role\":\"user\",\"content\":\"Firstly, I will try to communicate with them. if it is not working  I will take action. Which is allowed by institution.\"},{\"role\":\"assistant\",\"content\":\"You repeated the same answer. It seems like you\'re emphasizing the importance of communication and following institutional guidelines. However, I\'d like to see more depth in your response. \\n\\nCan you think of a specific situation where a student might be struggling, and how you would adapt your teaching approach to better support them?\"},{\"role\":\"user\",\"content\":\"I will include them in class activities.\"},{\"role\":\"assistant\",\"content\":\"You repeated the same answer again. It seems like you\'re suggesting inclusive practices, but I\'d like to see more details on how you would tailor those activities to meet the individual student\'s needs.\\n\\nWhat strategies would you use to differentiate instruction and make sure that all students, regardless of their abilities, feel engaged and challenged in the classroom?\"},{\"role\":\"user\",\"content\":\"Taking their opinion and their interest.\"},{\"role\":\"assistant\",\"content\":\"You repeated the same answer. While considering students\' opinions and interests is a good approach, it would be more effective to provide specific examples of how you would do this in a real classroom setting.\\n\\nLet\'s focus on assessment. How would you evaluate student learning and progress, and what types of assessments would you use to ensure you\'re meeting the needs of all students?\"},{\"role\":\"user\",\"content\":\"I will assess them. Assessment based on their creativity.\"},{\"role\":\"user\",\"content\":\"I will assess them. Assessment based on their creativity.\"},{\"role\":\"assistant\",\"content\":\"You repeated the same answer again. While creativity is an important aspect of learning, I\'d like to see more clarity on how you would specifically design and implement assessments that measure creativity.\\n\\nLet\'s move on to classroom management. How would you establish a positive and respectful classroom environment on the first day of class, and what strategies would you use to maintain it throughout the year?\"}]'),
(6, 0, 20, '', '', NULL, NULL, '2025-11-27 14:15:33', '[{\"role\":\"assistant\",\"content\":\"Hello, welcome to the interview for the full stack web developer position. My name is Emily, and I\'ll be conducting the interview today. I\'m a senior software engineer with over 8 years of experience in the industry. We\'re looking for a skilled developer who can work on a variety of projects, from front-end to back-end development.\\n\\nCan you start by telling me a little bit about your background and how you got into web development?\"},{\"role\":\"user\",\"content\":\"cdtffsdkfgdkfhgdfgsdkfgsdk\"},{\"role\":\"assistant\",\"content\":\"I\'m having trouble understanding your response. As a web developer, clear and concise communication is key, especially in a team environment. Could you try again, and provide a more detailed answer about your background and experience in web development?\"},{\"role\":\"user\",\"content\":\"dgfsdkf gsdkfgsd\"},{\"role\":\"user\",\"content\":\"dgfsdkf gsdkfgsd\"},{\"role\":\"assistant\",\"content\":\"It seems like you\'re having trouble providing a clear response. As a web developer, you\'ll be working on complex projects that require clear communication and problem-solving skills. Let\'s try to get back on track.\\n\\nCan you walk me through your process when approaching a new web development project, and how you ensure that you meet the requirements and deliver a high-quality product?\"}]'),
(7, 0, 22, '', '', NULL, NULL, '2025-11-28 15:40:28', '[{\"role\":\"assistant\",\"content\":\"Hello, welcome to the interview for the web developer position. My name is Emily, and I\'ll be conducting the interview today. I have a background in computer science and have worked with various web development teams in the past. I\'ll be asking you a series of questions to assess your skills and experience. \\n\\nCan you start by telling me a little bit about your background and how you got into web development?\"}]'),
(8, 0, 23, '', '', NULL, NULL, '2025-11-28 16:05:06', '[{\"role\":\"assistant\",\"content\":\"Hello, my name is Emily Wilson, and I\'m the team lead for the web development department at GreenTech Inc. We\'re a fast-paced company that specializes in creating innovative and user-friendly websites for our clients. I\'ll be conducting your interview today for the web developer position.\\n\\nCan you tell me a little bit about your background and how you became interested in web development?\"}]'),
(9, 0, 21, '', '', NULL, NULL, '2025-11-29 08:46:18', '[{\"role\":\"assistant\",\"content\":\"Hello, my name is Rachel, and I\'ll be conducting this interview today. I\'m the HR Manager for a company that specializes in various services and projects. We\'re looking for a skilled and experienced individual to fill the role of dasxzdsx, and I\'m excited to learn more about your qualifications.\\n\\nCan you start by telling me a little bit about your background and how you think your skills align with this position?\"},{\"role\":\"user\",\"content\":\"Myself, Ramanath Madurai, I am currently studying 3rd year of BCA and work on the project named EI interview coach with my.\"},{\"role\":\"assistant\",\"content\":\"It seems like you\'re a student working on a project, which is great for gaining practical experience. However, the dasxzdsx role requires someone with more experience and a proven track record in their field. \\n\\nCan you explain how your project, EI interview coach, has prepared you for a position like dasxzdsx, despite your limited work experience?\"},{\"role\":\"user\",\"content\":\"As I am a fresher and can learn quickly so I deserve this opportunity.\"},{\"role\":\"assistant\",\"content\":\"\\\"Your confidence is good, but be careful not to come across as entitled - it\'s the ability to demonstrate how you\'ll learn and grow with the role that really matters.\\\"\\n\\nCan you describe a time when you had to learn a new skill or take on a new challenge? How did you approach it, and what did you learn from the experience?\"},{\"role\":\"user\",\"content\":\"Thank you for your.\"},{\"role\":\"user\",\"content\":\"Thank you for your.\"},{\"role\":\"assistant\",\"content\":\"It seems like you started to say something but didn\'t finish your sentence. Could you please complete your thought?\\n\\nAlso, \\\"Your response was a bit abrupt, let\'s try to keep the conversation flowing.\\\"\\n\\nCan you tell me what motivated you to apply for the dasxzdsx position, despite it being a role that typically requires more experience?\"}]'),
(10, 0, 24, '', '', NULL, NULL, '2025-11-29 09:39:33', '[{\"role\":\"assistant\",\"content\":\"Hello, I\'m Emily, the principal of this school, and I\'ll be conducting your interview today. We\'re looking for a dedicated and passionate teacher to join our team, and I\'m excited to learn more about your qualifications and experience.\\n\\nCan you start by telling me a little bit about your background and what inspired you to become a teacher?\"},{\"role\":\"user\",\"content\":\"hello i am neha\"},{\"role\":\"assistant\",\"content\":\"Nice to meet you, Neha. It sounds like we had a brief introduction earlier. Let\'s start fresh. Can you tell me a little bit about your background and what inspired you to become a teacher?\"},{\"role\":\"user\",\"content\":\"Hello. Hello.\"},{\"role\":\"assistant\",\"content\":\"It seems like we\'re having a bit of a repetition there, Neha. Let\'s try to move forward. As a teacher, effective communication is key. Can you share an example of a time when you effectively communicated a complex idea to a student or a group of students?\"},{\"role\":\"user\",\"content\":\"at the time of cloud computing period\"},{\"role\":\"assistant\",\"content\":\"Neha, it seems like you\'re repeating the same phrase again. Cloud computing is indeed an important topic, but I\'d like to hear more about your teaching experience and how you engage with your students. Can you think of a way to make a topic like cloud computing more relatable and interesting for your students?\"},{\"role\":\"user\",\"content\":\"cvb\"},{\"role\":\"user\",\"content\":\"cvb\"},{\"role\":\"assistant\",\"content\":\"Neha, I think we might be getting a bit stuck. As a teacher, you\'ll be expected to communicate clearly and concisely with your students, colleagues, and parents. Can you tell me about a time when you had to adapt to a difficult or unexpected situation in the classroom?\"}]'),
(11, 0, 26, '', '', NULL, NULL, '2025-11-29 09:55:22', '[{\"role\":\"assistant\",\"content\":\"Hello, thank you for coming in today. My name is Emily Chen, and I\'ll be conducting your interview for the web developer position. I\'ll be evaluating your skills and experience to determine if you\'re a good fit for our team. \\n\\nCan you start by telling me a little bit about your background and how you became interested in web development?\"},{\"role\":\"user\",\"content\":\"Hello. Bye.\"},{\"role\":\"user\",\"content\":\"Hello. Bye.\"},{\"role\":\"assistant\",\"content\":\"It seems like we might have gotten off to a bit of a strange start. Typically, I\'d expect a candidate to ask about the company, the position, or their qualifications. Let\'s try to get back on track.\\n\\nCould you tell me about any relevant projects or experiences you have with web development?\"}]'),
(12, 0, 27, '', '', NULL, NULL, '2025-11-29 11:03:37', '[{\"role\":\"assistant\",\"content\":\"Hello, my name is Emily Chen, and I\'ll be conducting your interview today for the web developer position. We\'re excited to learn more about your qualifications and experience. \\n\\nCan you start by telling me a little bit about your background in web development and what motivated you to apply for this role?\"},{\"role\":\"user\",\"content\":\"hello im vintage an dim pursuing bca degree from dharwad university\"},{\"role\":\"user\",\"content\":\"hello im vintage an dim pursuing bca degree from dharwad university\"},{\"role\":\"assistant\",\"content\":\"It sounds like you\'re currently studying for a degree in BCA. While it\'s great that you\'re pursuing a relevant field, I\'d like to hear about any practical experience or projects you\'ve worked on that demonstrate your web development skills.\\n\\nCan you share with me any personal projects or coding exercises that you\'ve completed, and how they\'ve helped you develop your skills as a web developer?\"}]'),
(13, 0, 28, '', '', NULL, NULL, '2025-11-29 11:07:02', '[{\"role\":\"assistant\",\"content\":\"Hello, I\'m Alex, the lead developer here at NovaTech, a company that specializes in creating innovative web applications. We\'re looking for a talented web developer to join our team, and I\'m excited to learn more about your skills and experience. Can you start by telling me, what inspired you to become a web developer, and what do you think are the most important skills for a web developer to have in today\'s industry?\"},{\"role\":\"user\",\"content\":\"hello\"},{\"role\":\"user\",\"content\":\"hello\"},{\"role\":\"assistant\",\"content\":\"It sounds like we\'re getting off to a great start. I\'m looking for a bit more substance, though. Can you give me a specific example of a project you\'ve worked on in the past that showcases your web development skills?\"}]'),
(14, 0, 29, '', '', NULL, NULL, '2025-11-29 11:14:34', '[{\"role\":\"assistant\",\"content\":\"Hello, I\'m Alex, a software engineer manager, and I\'ll be conducting your interview today for a software testing position. This is a 30-minute interview, but don\'t worry, we\'ll take our time to discuss the topics thoroughly. Can you tell me, what inspired you to pursue a career in software testing, and what do you think are some of the most significant challenges in this field?\"},{\"role\":\"user\",\"content\":\"fhghh\"},{\"role\":\"user\",\"content\":\"fhghh\"},{\"role\":\"assistant\",\"content\":\"I\'m having a bit of trouble understanding your responses. As a software engineer, clear communication is crucial, especially in written documentation. Could you rephrase your answers in complete sentences, and let\'s try to move forward? What experience do you have with testing methodologies, such as Test-Driven Development (TDD) or Behavior-Driven Development (BDD)?\"}]'),
(15, 0, 30, '', '', NULL, NULL, '2025-12-03 22:09:30', '[{\"role\":\"assistant\",\"content\":\"Hello, my name is Emily, and I\'ll be conducting this interview for an architect position. We\'re a leading architectural firm, and we\'re looking for talented individuals to join our team. Our firm specializes in sustainable and innovative designs, and we\'re excited to hear about your experience and qualifications.\\n\\nWhat inspired you to become an architect, and what motivated you to apply for this position?\"},{\"role\":\"user\",\"content\":\"I’ve always been fascinated by how thoughtful design can shape the way people live and interact with their environment. Architecture allows me to combine creativity with problem-solving to create meaningful spaces. I’m particularly motivated to apply for this position because your firm focuses on sustainable and innovative design, which aligns strongly with my values and the direction I want to grow professionally.\"},{\"role\":\"assistant\",\"content\":\"Your passion for sustainable and innovative design is evident, and it\'s great that you\'re looking to grow professionally in that direction. However, I\'d like to dig a bit deeper into your experience. Can you tell me about a project you worked on in the past that showcased your ability to balance creative vision with practical considerations, such as budget and regulatory requirements?\"},{\"role\":\"user\",\"content\":\"Certainly. In my previous role, I worked on a community library project where I was responsible for both design development and coordination with budgeting and regulatory teams. While designing an open, naturally lit layout, I had to ensure compliance with local building codes and accessibility standards. We initially proposed higher-cost materials, but by switching to energy-efficient alternatives and optimizing structural elements, we reduced the budget by 15% without compromising the design vision. The project was completed on schedule and received positive community feedback for both functionality and aesthetics.\"},{\"role\":\"user\",\"content\":\"Certainly. In my previous role, I worked on a community library project where I was responsible for both design development and coordination with budgeting and regulatory teams. While designing an open, naturally lit layout, I had to ensure compliance with local building codes and accessibility standards. We initially proposed higher-cost materials, but by switching to energy-efficient alternatives and optimizing structural elements, we reduced the budget by 15% without compromising the design vision. The project was completed on schedule and received positive community feedback for both functionality and aesthetics.\"},{\"role\":\"assistant\",\"content\":\"That\'s a great example of how you effectively managed multiple stakeholders and priorities to deliver a successful project. Your ability to think creatively and find cost-effective solutions while maintaining design integrity is impressive. \\n\\nCan you walk me through your process when approaching a complex design problem, such as how you would balance competing demands from clients, stakeholders, and your own design vision?\"}]'),
(16, 0, 31, '', '', NULL, NULL, '2025-12-03 22:42:44', '[{\"role\":\"assistant\",\"content\":\"Hello, I\'m Emily, the lead designer at a creative agency, and I\'ll be conducting your interview today. We\'re looking for a talented designer to join our team, and I\'m excited to learn more about your qualifications and experience. Can you start by telling me a little bit about your background and how you became interested in the field of design?\"},{\"role\":\"user\",\"content\":\"gdhcjkxl;\"},{\"role\":\"assistant\",\"content\":\"I\'m having a bit of trouble understanding your response. Could you please provide a clear and concise answer to the question? As a designer, communication is a key part of the job, so I\'d like to see your ability to articulate your thoughts and experiences.\\n\\nWhat inspired you to pursue a career in design, and what motivates you to create visually appealing and effective designs?\"},{\"role\":\"user\",\"content\":\"hjnmk,l.;\\/\'\"},{\"role\":\"assistant\",\"content\":\"It seems like we\'re having some trouble getting started. As a designer, it\'s essential to be able to clearly articulate your ideas and respond to feedback.\\n\\nLet\'s try to refocus the conversation. Can you tell me about a particularly challenging design project you\'ve worked on in the past, and how you overcame any obstacles that arose?\"},{\"role\":\"user\",\"content\":\"Hello.\"},{\"role\":\"user\",\"content\":\"Hello.\"},{\"role\":\"assistant\",\"content\":\"It seems like we\'re exchanging pleasantries, but we haven\'t really gotten into the substance of the interview yet. Let\'s try to move forward.\\n\\nAs a creative agency, we\'re looking for designers who can think outside the box and come up with innovative solutions to our clients\' problems. Can you walk me through your design process when approaching a new project, and how you ensure that your final product meets the client\'s needs?\"}]'),
(17, 0, 32, '', '', NULL, NULL, '2025-12-03 22:51:24', '[{\"role\":\"assistant\",\"content\":\"Hello, my name is Emily Lee, and I\'ll be conducting your interview for the position of a fashion designer today. I\'m looking forward to learning more about your background and experience in the field of fashion. Can you start by telling me a little bit about your educational background and how it has prepared you for a career as a fashion designer?\"},{\"role\":\"user\",\"content\":\"dgyfjvfjdfiut8ewryr\"},{\"role\":\"assistant\",\"content\":\"I didn\'t quite catch that. As a fashion designer, it\'s essential to communicate your ideas effectively and clearly. Could you try again, and tell me about your educational background and how it has prepared you for a career in fashion?\"},{\"role\":\"user\",\"content\":\"ofughofhgoefd\"},{\"role\":\"assistant\",\"content\":\"It seems like we\'re having a bit of trouble getting started. As a fashion designer, you\'ll be working with various materials, textures, and colors to create visually appealing designs. Can you walk me through your process when it comes to selecting fabrics and colors for a new collection?\"},{\"role\":\"user\",\"content\":\"gjfojgvofd\"},{\"role\":\"user\",\"content\":\"gjfojgvofd\"},{\"role\":\"assistant\",\"content\":\"It seems like we\'re having some difficulty communicating. As a fashion designer, you\'ll need to be able to articulate your ideas and vision to clients and colleagues. Let\'s try to focus on your experience. Have you worked on any notable fashion projects or collections in the past that you\'re particularly proud of?\"}]'),
(18, 0, 33, '', '', NULL, NULL, '2025-12-03 22:56:38', '[{\"role\":\"assistant\",\"content\":\"Hello, my name is Emily and I\'ll be conducting your interview for the Builder position today. Can you start by telling me a little bit about your background and how you became interested in the construction industry?\"},{\"role\":\"user\",\"content\":\"ytyuiop[kojihghjkl;\'\"},{\"role\":\"assistant\",\"content\":\"Unfortunately, that\'s not a clear answer. As a builder, effective communication and clear expression of ideas are crucial. It would be beneficial to rephrase your answer in a way that showcases your relevant experience and skills. \\n\\nCan you describe a particularly challenging construction project you\'ve worked on and how you overcame any obstacles that arose?\"},{\"role\":\"user\",\"content\":\"f\'glfb,r\"},{\"role\":\"assistant\",\"content\":\"It seems like you\'re having trouble articulating your thoughts. As a builder, being able to convey your ideas and plans to clients and colleagues is essential. Let\'s try to get back on track.\\n\\nCan you tell me about your experience with building codes and regulations? How do you stay up-to-date with changes to local building codes?\"},{\"role\":\"user\",\"content\":\"dfdsf\"},{\"role\":\"user\",\"content\":\"dfdsf\"},{\"role\":\"assistant\",\"content\":\"It\'s difficult to understand what you\'re trying to say. As a builder, being able to provide clear and concise information to clients and authorities is a key part of the job. \\n\\nCan you describe your experience with project management software and how you\'ve used it to track progress and stay organized on construction sites?\"}]');

-- --------------------------------------------------------

--
-- Table structure for table `responses`
--

CREATE TABLE `responses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `interview_id` int(11) NOT NULL,
  `answers` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`answers`)),
  `audio_urls` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`audio_urls`)),
  `overall_score` float DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email_verified` tinyint(1) DEFAULT 0,
  `verify_token` varchar(128) DEFAULT NULL,
  `reset_token` varchar(128) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_image` varchar(255) DEFAULT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `email_verified`, `verify_token`, `reset_token`, `reset_expires`, `created_at`, `profile_image`, `role`) VALUES
(1, 'alice sherif', 'xyz12@gmail.com', '$2y$10$Zrwc7u5KKkM7fx.6FAeOKeg02TmyiYOo6TM3rowwGtFXDJ/EsT7te', 0, NULL, NULL, NULL, '2025-11-23 10:08:21', NULL, 'user'),
(2, 'robin malhotra', 'sdf12@gmail.com', '$2y$10$6emJL8A2O78D9ta9qVXtmeyeIGC40XBKDuQOkNi.P1ZAlnPi0sF5S', 0, NULL, NULL, NULL, '2025-11-23 14:41:21', NULL, 'user'),
(3, 'robin malhotra', 'abcd@gmail.com', '$2y$10$.oNL5EYc9lYBrM2id4F2P.zY0ih7nlEUBb/a/wsgs9NOmJJvxqJNa', 0, NULL, NULL, NULL, '2025-11-24 13:48:23', NULL, 'user'),
(5, 'robin malhotra', 'xyz34@gmail.com', '$2y$10$S5CXA6ppsMkcP.dnDmTkPe4JVlBYUEYLOMBKq3N8DWpPBS5l.BZX2', 0, NULL, NULL, NULL, '2025-11-24 17:21:01', NULL, 'user'),
(7, 'robin malhotra', 'kgf12@gmail.com', '$2y$10$6pULIxVwpE8.kDLwfgQYB.4nJ9N6ctsS2YwbFRz7Q2Fo/iJblMySe', 0, NULL, NULL, NULL, '2025-11-24 17:24:35', NULL, 'user'),
(9, 'alice sherif', 'bfxgb@gmail.com', '$2y$10$uerilNkBjLxSm1f2eDFvsej48J55aopYkeuFr/zeUmM.T3ZXpHxFy', 0, NULL, NULL, NULL, '2025-11-24 17:31:40', NULL, 'user'),
(10, 'robin malhotra', 'sdfa@gmail.com', '$2y$10$hGFtXtW8e62LypEFDNbNEuvLSUsA1J6yjy3FEiVIwkLPYB3TRWsHu', 0, NULL, NULL, NULL, '2025-11-24 17:33:40', NULL, 'user'),
(11, 'robin malhotra', 'vbx@gmail.com', '$2y$10$TpTeM9m6Qa3Uo.j5Gblolec5xFSUTAtv7FpDLLDwjtNnGlyoQHl1i', 0, NULL, NULL, NULL, '2025-11-24 17:37:59', NULL, 'user'),
(12, 'robin malhotra', 'sdfg@gmaill.com', '$2y$10$DFgUR11N.tDUmWgrJjVvCuMmvHLZMG5PTd3Q0vMLssHlU/jDAUipW', 0, NULL, NULL, NULL, '2025-11-24 17:44:47', NULL, 'user'),
(13, 'robin malhotra', 'hasdgjh@gmail.com', '$2y$10$UmN2SPEVfbs06K3p2lUtieTUVZrtFNqlbHHf.Kcm67h7kbWwVj90O', 0, NULL, NULL, NULL, '2025-11-24 18:10:44', NULL, 'user'),
(14, 'alice sherif', 'dfg@gmail.com', '$2y$10$czswkE1jMjkHvcK4jXzqJu3SLTwyU1.58VEhDEIpnTwnrcJ5yPPj2', 0, NULL, NULL, NULL, '2025-11-24 18:18:24', NULL, 'user'),
(15, 'alice sherif', 'jkcbmn@gmail.com', '$2y$10$QHSSRAmAMNbA2sm42uAf6u32vVztBT/VAqEMl1ZERu4WfBP2H/.Cm', 0, NULL, NULL, NULL, '2025-11-24 18:25:19', '6924a30fa4412.jfif', 'user'),
(16, 'rumana', 'rumanaladubai@gmail.com', '$2y$10$T9MqJBSWpxKbK6wbkVTEZ.0FPQ8TMUXLowmgK3LYH4XHW8PKRkQrm', 0, NULL, NULL, NULL, '2025-11-25 03:54:18', '6925286a928fc.png', 'admin'),
(17, 'vintage', 'sam@gmail.com', '$2y$10$t30ZWQcW8sr3Gh56RS9Jeu.G6acw6a2muoMnmhNU8JEAtF0S1oCvS', 0, NULL, NULL, NULL, '2025-11-25 03:56:46', NULL, 'user'),
(19, 'rumana', 'shaheenladubai@gmail.com', '$2y$10$voPypRBC3DK6agBj2eYYTONRlQP0kDqjvsVIpTnadXO2U1wIsrXBK', 0, NULL, NULL, NULL, '2025-11-25 09:16:53', NULL, 'user'),
(20, 'interview coach', 'amita@gmail.com', '$2y$10$NEoDQQ6trxBL4FsmPre7fepyoPVvczNhD.SqRl410UVJRwIQcXXeq', 0, NULL, NULL, NULL, '2025-11-25 09:48:27', NULL, 'user'),
(21, 'ruman', 'abx34@gmail.com', '$2y$10$ZfbyWKxPAPiU0SnbyHBDeOWcROB6IkeFQKCy5YeK2H0JvvEhCpgpC', 0, NULL, NULL, NULL, '2025-11-25 10:23:02', NULL, 'user'),
(22, 'shaheen', 'shaheen@gmail.com', '$2y$10$Z5gbdgQmwSHjFbSdZbjW2.OdKS6noCX3hj0q0c.eaaodnxMvc5Cju', 0, NULL, NULL, NULL, '2025-11-25 12:58:32', NULL, 'user'),
(23, 'priyanka', 'pri@gmail.com', '$2y$10$1h2ph.xlLg6.JjKqamiXD.jaKCPGpqCtsc13UOWyrp2Smx9qzbCb.', 0, NULL, NULL, NULL, '2025-11-26 03:19:55', NULL, 'user'),
(25, 'rumana', 'ru@gmail.com', '$2y$10$nVli3TDEYkRyMRfQMcHGaObezkgXe9LrLDT06ieQdWWq59/CIRaq2', 0, NULL, NULL, NULL, '2025-11-26 03:31:21', NULL, 'user'),
(26, 'hello', 'hello@gmail.com', '$2y$10$ByUzspjCBQxjl6CO46eXZu11ORl58wVHvAl76Wx/Sp28Tviu2Oxze', 0, NULL, NULL, NULL, '2025-11-26 05:00:49', NULL, 'user'),
(27, 'ss', 'ss@gmail.com', '$2y$10$HwRYXIfBcssi/N0LgoYXdO3TUiG9YhufQ14MrZLqJ48wuKZJG.pz2', 0, NULL, NULL, NULL, '2025-11-26 05:28:51', NULL, 'user'),
(28, 'ruman', 'rum@gmail.com', '$2y$10$8C8i7zDGxQt3nSuLOP/RweTkKiK9w/i4yb/AhiZRcOicsp877W/4e', 0, NULL, NULL, NULL, '2025-11-26 05:41:49', NULL, 'user'),
(29, 'vintage', 'vintage@gmail.com', '$2y$10$5.CwjCOVzzZD6KvtvY2Td.cF1xfTBlJdkJMGHqE.E9E4UTsLs3poK', 0, NULL, NULL, NULL, '2025-11-26 07:01:00', NULL, 'user'),
(30, 'rumana', 'ruma@gmail.com', '$2y$10$h7dCu.PcZbJ7OrKThhXRd.25q/dQ1.ZIbjP.9C9EQyMW/I6UPMM.G', 0, NULL, NULL, NULL, '2025-11-26 08:41:56', NULL, 'user'),
(31, 'robin malhotra', 'robin@gmail.om', '$2y$10$XT9hoQ/cU5pbtuo2LdDbduKMGOLgwdPTUpnxRzHmEnbHkE.oiV34O', 0, NULL, NULL, NULL, '2025-11-26 16:23:26', '6927297e37cf6.jfif', 'user'),
(32, 'alice sherif', 'alice@gmail.com', '$2y$10$AQJj5qSnZC7ghyA1RydC2.eo1G9Vl4grORF1c51AyYkGXOJeOn8yS', 0, NULL, NULL, NULL, '2025-11-26 16:56:26', NULL, 'user'),
(36, 'vintage', 'win@gmail.com', '$2y$10$pGmIdZYIp0IZDAq4Dk2U/usnCB5dPpAIHZgI95ZC.iEi9CP0NnMm6', 0, NULL, NULL, NULL, '2025-11-27 03:19:53', NULL, 'user'),
(37, 'samata nayak', 'samata@gmail.com', '$2y$10$I4ZKnpmecMsCnRg662h2/eIVY1AMIkMoa13B0X.4mR1MUL2B5eiNO', 0, NULL, NULL, NULL, '2025-11-27 06:26:09', NULL, 'user'),
(39, 'Amit', 'aaaa@gmail.com', '$2y$10$QzVLKjKARSvFuIiHOtTwk.EUpX92DWbTkif3DGQgQVAynsCvkLmvW', 0, NULL, NULL, NULL, '2025-11-27 06:33:08', NULL, 'user'),
(40, 'Example', 'ex@gmail.com', '$2y$10$4WXtT5giD5dMqCmMFf0uFObBwSdLeW4jjKrpideVsq9weVATvZTPa', 0, NULL, NULL, NULL, '2025-11-27 08:42:53', NULL, 'user'),
(41, 'neha', 'shettammanverneha@gmail.com', '$2y$10$y4e1nsFGJZqP2ZokkbCvxeph4NzJ4xMNMUq9gF8pfPMJojfZgpN22', 0, NULL, NULL, NULL, '2025-11-28 10:09:07', NULL, 'user'),
(42, 'vintage', 'vin@gmai.com', '$2y$10$mM8YRsJXu8HlPlAOwdABq.MdqxhGQYQm4zbYu98.9wIoIfJ5pO9ZG', 0, NULL, NULL, NULL, '2025-11-28 10:34:40', NULL, 'user'),
(43, 'neha', 'shettammanaverneha@gmail.com', '$2y$10$R6zdL1UJeaLQ.VV2Greo1.49IeRI3QTG53t9KbtXrIJOFrfvieqJK', 0, NULL, NULL, NULL, '2025-11-29 04:08:43', NULL, 'user'),
(44, 'sam', 'sam1@gmail.com', '$2y$10$iEEXO7TjZK7eqq6eMzNR.uh1vt.oXNYwOMLGtMpMi1/nPo0MXfOIu', 0, NULL, NULL, NULL, '2025-11-29 04:24:40', NULL, 'user'),
(45, 'vintage', 'vvv@gmail.com', '$2y$10$PmiQfWS6ZqxaD7vmImPj2uEJ91f0g.gnQrksfVviL/Q5hwh7B/a4C', 0, NULL, NULL, NULL, '2025-11-29 05:33:12', NULL, 'user'),
(46, 'punit', 'punit@gmail.com', '$2y$10$tn0OLqtQGcd.VTxmFYhZP.ZNhl4gmx84WAgRskEtWQetSfBUFj0F.', 0, NULL, NULL, NULL, '2025-11-29 05:36:35', NULL, 'user'),
(47, 'sahana', 'sahana@gmail.com', '$2y$10$kHqkNkLr.WOAr9KlYt0d8edISn.X/.Ey7fF3JFRlaZuWJQgwNysAG', 0, NULL, NULL, NULL, '2025-11-29 05:43:40', NULL, 'user'),
(49, 'Admin', 'admin@gmail.com', '$2y$10$Rb0uE7oQCiQT82gOCahgeu3ydiD6lX3gwciAMgtJ3tlcUvT4YLzue', 1, NULL, NULL, NULL, '2025-12-03 15:00:37', NULL, 'admin'),
(52, 'azra', 'azra@123', '$2y$10$L.MeQvyN8LFdjmogGaF1w.2Pi.Mj2c6nS5H85RNbXrUGVzRO4P3fu', 0, NULL, NULL, NULL, '2025-12-03 16:37:18', NULL, 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `answers`
--
ALTER TABLE `answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attempt_id` (`attempt_id`);

--
-- Indexes for table `attempts`
--
ALTER TABLE `attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `interview_id` (`interview_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `candidate_feedback`
--
ALTER TABLE `candidate_feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `candidate_reviews`
--
ALTER TABLE `candidate_reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chat_history`
--
ALTER TABLE `chat_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `session_id` (`session_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `interviews`
--
ALTER TABLE `interviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `interview_sessions`
--
ALTER TABLE `interview_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `interview_id` (`interview_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `interview_transcripts`
--
ALTER TABLE `interview_transcripts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `responses`
--
ALTER TABLE `responses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `answers`
--
ALTER TABLE `answers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `attempts`
--
ALTER TABLE `attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `candidate_feedback`
--
ALTER TABLE `candidate_feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `candidate_reviews`
--
ALTER TABLE `candidate_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `chat_history`
--
ALTER TABLE `chat_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `interviews`
--
ALTER TABLE `interviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `interview_sessions`
--
ALTER TABLE `interview_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `interview_transcripts`
--
ALTER TABLE `interview_transcripts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `responses`
--
ALTER TABLE `responses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `answers`
--
ALTER TABLE `answers`
  ADD CONSTRAINT `answers_ibfk_1` FOREIGN KEY (`attempt_id`) REFERENCES `attempts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attempts`
--
ALTER TABLE `attempts`
  ADD CONSTRAINT `attempts_ibfk_1` FOREIGN KEY (`interview_id`) REFERENCES `interviews` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attempts_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chat_history`
--
ALTER TABLE `chat_history`
  ADD CONSTRAINT `chat_history_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `interview_sessions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `interview_sessions`
--
ALTER TABLE `interview_sessions`
  ADD CONSTRAINT `interview_sessions_ibfk_1` FOREIGN KEY (`interview_id`) REFERENCES `interviews` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `interview_sessions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `responses`
--
ALTER TABLE `responses`
  ADD CONSTRAINT `responses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
