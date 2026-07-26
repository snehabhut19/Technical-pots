const fs = require('fs');
const path = require('path');

const imgDir = path.join(__dirname, '..', 'images');
if (!fs.existsSync(imgDir)) {
  fs.mkdirSync(imgDir, { recursive: true });
}

// Function to generate rich visual SVG representations matching screenshot aesthetics
function createSvgImage(filename, title, subtitle, bgColor1, bgColor2, accentColor, iconSvg = '') {
  const filePath = path.join(imgDir, filename);
  const svgContent = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 500" width="800" height="500">
  <defs>
    <linearGradient id="grad_${filename.replace(/[^a-zA-Z0-9]/g, '_')}" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="${bgColor1}" />
      <stop offset="100%" stop-color="${bgColor2}" />
    </linearGradient>
    <filter id="shadow" x="-10%" y="-10%" width="120%" height="120%">
      <feDropShadow dx="0" dy="10" stdDeviation="15" flood-color="#000000" flood-opacity="0.25"/>
    </filter>
  </defs>
  
  <!-- Background -->
  <rect width="100%" height="100%" fill="url(#grad_${filename.replace(/[^a-zA-Z0-9]/g, '_')})"/>

  <!-- Decorative Pattern Elements -->
  <circle cx="700" cy="80" r="180" fill="${accentColor}" opacity="0.08" />
  <circle cx="100" cy="420" r="140" fill="${accentColor}" opacity="0.05" />
  <path d="M -50 300 Q 200 150 400 350 T 850 200" fill="none" stroke="${accentColor}" stroke-width="2" opacity="0.15" />
  <path d="M -50 350 Q 250 200 450 400 T 850 250" fill="none" stroke="#ffffff" stroke-width="1.5" opacity="0.1" />

  <!-- Center Graphic Icon if provided -->
  ${iconSvg ? `<g transform="translate(400, 210) scale(1.5)" filter="url(#shadow)">${iconSvg}</g>` : ''}

  <!-- Text Overlay -->
  <g text-anchor="middle" font-family="'Lexend Deca', sans-serif">
    <text x="400" y="${iconSvg ? '340' : '240'}" font-size="28" font-weight="700" fill="#ffffff" letter-spacing="1.5">${title}</text>
    <text x="400" y="${iconSvg ? '375' : '285'}" font-size="16" font-weight="400" fill="${accentColor}" letter-spacing="1">${subtitle}</text>
  </g>
  
  <!-- Subtle Border Overlay -->
  <rect width="100%" height="100%" fill="none" stroke="#ffffff" stroke-width="2" opacity="0.08"/>
</svg>`;

  fs.writeFileSync(filePath, svgContent, 'utf8');
}

// Icon SVGs
const cityIcon = `<g transform="translate(-40, -40)"><path d="M0,40 L0,-20 L20,-20 L20,-40 L40,-40 L40,40 Z M25,40 L25,-10 L45,-10 L45,-30 L65,-30 L65,40 Z" fill="${'#f4c430'}" opacity="0.9"/><rect x="-35" y="-10" width="20" height="50" fill="#ffffff" opacity="0.8"/></g>`;
const archIcon = `<g transform="translate(-30, -30)"><path d="M0,60 L0,20 Q30,-10 60,20 L60,60 L45,60 L45,25 Q30,10 15,25 L15,60 Z" fill="#f4c430"/></g>`;
const laptopIcon = `<g transform="translate(-30, -20)"><rect x="5" y="0" width="50" height="32" rx="3" fill="#ffffff"/><path d="M0,35 L60,35 L55,42 L5,42 Z" fill="#f4c430"/></g>`;
const playIcon = `<g transform="translate(-30, -20)"><rect x="-10" y="-10" width="80" height="60" rx="12" fill="#ff0000"/><polygon points="25,20 45,30 25,40" fill="#ffffff"/></g>`;
const gradCapIcon = `<g transform="translate(-30, -25)"><polygon points="30,0 60,15 30,30 0,15" fill="#f4c430"/><path d="M12,22 L12,40 Q30,50 48,40 L48,22" fill="none" stroke="#ffffff" stroke-width="4"/></g>`;
const labIcon = `<g transform="translate(-20, -30)"><path d="M15,0 L25,0 L25,15 L35,35 Q40,45 30,50 L10,50 Q0,45 5,35 L15,15 Z" fill="#f4c430"/><circle cx="20" cy="40" r="4" fill="#ffffff"/></g>`;

// Generate Image Files
createSvgImage('hero-1.jpg', 'MUMBAI CAMPUS SKYLINE', 'University of Aberdeen India', '#0b2942', '#051421', '#f4c430', cityIcon);
createSvgImage('hero-2.jpg', 'SCOTTISH HERITAGE 1495', '500+ Years of Academic Excellence', '#0a2338', '#081a29', '#f4c430', archIcon);

// Stats
createSvgImage('stat-1.jpg', 'HISTORIC QUADRANGLE', 'Established 1495', '#163852', '#0b2032', '#f4c430', archIcon);
createSvgImage('stat-2.jpg', 'TOP 15 UK UNIVERSITY', 'Guardian University Guide 2024', '#163852', '#0b2032', '#f4c430', archIcon);
createSvgImage('stat-3.jpg', '#2 STUDENT SATISFACTION', 'NSS 2023 Survey', '#163852', '#0b2032', '#f4c430', archIcon);

// Why Choose Aberdeen (6 cards)
createSvgImage('choose-1.jpg', 'UK DEGREE IN INDIA', 'Authentic Scottish Education', '#1c3e5e', '#0f273d', '#f4c430', laptopIcon);
createSvgImage('choose-2.jpg', 'WORLD CLASS FACULTY', 'International Professors', '#1c3e5e', '#0f273d', '#f4c430', laptopIcon);
createSvgImage('choose-3.jpg', 'GLOBAL NETWORK', '100,000+ Alumni Worldwide', '#1c3e5e', '#0f273d', '#f4c430', laptopIcon);
createSvgImage('choose-4.jpg', 'MODERN CAMPUS BKC', 'Bandra Kurla Complex Mumbai', '#1c3e5e', '#0f273d', '#f4c430', laptopIcon);
createSvgImage('choose-5.jpg', 'CAREER EXCELLENCE', '96% Graduate Placement', '#1c3e5e', '#0f273d', '#f4c430', laptopIcon);
createSvgImage('choose-6.jpg', 'SCHOLARSHIP OPPORTUNITIES', 'Merit Based Funding', '#1c3e5e', '#0f273d', '#f4c430', laptopIcon);

// Video Thumbnail
createSvgImage('video-thumb.jpg', 'BANDRA-WORLI SEA LINK', 'Campus Experience Video', '#0d324d', '#071b2b', '#f4c430', playIcon);

// Programmes
createSvgImage('prog-ug.jpg', 'UNDERGRADUATE PROGRAMMES', 'BSc, BBA, BEng Degrees', '#0f2f4a', '#061624', '#f4c430', laptopIcon);
createSvgImage('prog-pg.jpg', 'POSTGRADUATE PROGRAMMES', 'MSc, MBA, LLM Degrees', '#0f2f4a', '#061624', '#f4c430', gradCapIcon);

// Careers
createSvgImage('careers.jpg', 'CAREERS & EMPLOYABILITY', 'Global Industry Connections', '#184263', '#0c2438', '#f4c430', laptopIcon);

// CTA Student
createSvgImage('cta-student.jpg', 'STUDENT LIFE', 'Join Aberdeen 2026', '#1a3750', '#0a1a27', '#f4c430', gradCapIcon);

// Student Life (4 cards)
createSvgImage('life-1.jpg', 'GLOBAL MOBILITY PROGRAM', 'Study in Scotland & India', '#0f2a40', '#061624', '#f4c430', archIcon);
createSvgImage('life-2.jpg', 'GLOBAL SCHOLARS PROGRAM', 'Research Excellence', '#0f2a40', '#061624', '#f4c430', laptopIcon);
createSvgImage('life-3.jpg', 'ABROAD ROTATION PROGRAM', 'International Exposure', '#0f2a40', '#061624', '#f4c430', gradCapIcon);
createSvgImage('life-4.jpg', 'GLOBAL LEADERS PROGRAM', 'Executive Mentorship', '#0f2a40', '#061624', '#f4c430', laptopIcon);

// Alumni
createSvgImage('alumni.jpg', 'ALUMNI NETWORK', 'Celebrating Success Worldwide', '#1a4366', '#0d253b', '#f4c430', gradCapIcon);

// Latest News
createSvgImage('news-featured.jpg', 'MEDICAL SCIENCE RESEARCH', 'New Program Announcement', '#133550', '#0a1d2d', '#f4c430', labIcon);
createSvgImage('news-1.jpg', 'RESEARCH RANKINGS', 'International Honors', '#1b4060', '#0e2336', '#f4c430', labIcon);
createSvgImage('news-2.jpg', 'BKC CAMPUS BUILD', 'State of the Art Facilities', '#1b4060', '#0e2336', '#f4c430', archIcon);
createSvgImage('news-3.jpg', '2026 SCHOLARSHIPS', 'Financial Aid Released', '#1b4060', '#0e2336', '#f4c430', gradCapIcon);
createSvgImage('news-4.jpg', 'EDUCATION SUMMIT', 'Global Conference Mumbai', '#1b4060', '#0e2336', '#f4c430', cityIcon);

console.log('Successfully generated all image assets in /images directory.');
