const ftp = require("basic-ftp");

async function deploy() {
    const client = new ftp.Client();
    client.ftp.verbose = true;
    try {
        await client.access({
            host: "ftpupload.net",
            user: "if0_41873859",
            password: "r39yOKBmfdR",
            secure: false
        });
        console.log("Connected to FTP successfully!");
        
        await client.uploadFrom("e:\\xampp\\htdocs\\DalatVibe\\DalatVibe_Deployment.zip", "htdocs/DalatVibe_Deployment.zip");
        console.log("Uploaded DalatVibe_Deployment.zip successfully!");
        
    } catch(err) {
        console.log("FTP Error:", err);
    }
    client.close();
}

deploy();
