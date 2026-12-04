import java.awt.BorderLayout;
import javax.swing.JFrame;
import javax.swing.JTabbedPane;


public class CourseRegistrationSystem extends JFrame{
    public static JTabbedPane tabs;
    public static input Input;
    public static output Output;

    static public void setTab(int i){
        tabs.setSelectedIndex(i);
    }

    public CourseRegistrationSystem(){
        tabs = new JTabbedPane();
        Input = new input();
        Output = new output();
        add(tabs, BorderLayout.CENTER);
        tabs.add("Output", Output);
        tabs.add("Input", Input);
    }

    public static void main(String args[]){
        CourseRegistrationSystem frame = new CourseRegistrationSystem();

        frame.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        frame.setSize(410,320);
        frame.setVisible(true);
    }
}
